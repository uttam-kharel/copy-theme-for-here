@php
    use \App\Models\Setting;
@endphp

<section class="py-16 bg-white dark:bg-gray-900">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-10">
            <h2 class="text-3xl font-bold text-gray-900 dark:text-white">{{ Setting::get('tools_title', 'Health Tools') }}</h2>
            <p class="mt-3 text-gray-600 dark:text-gray-400">{{ Setting::get('tools_subtitle', 'Useful calculators for your health') }}</p>
        </div>

        <div class="grid md:grid-cols-3 gap-6"
            x-data="{
                activeTab: 'bmi',
                // BMI
                weight: '', height: '', bmiResult: null,
                calcBMI() {
                    if (this.weight > 0 && this.height > 0) {
                        const hm = this.height / 100;
                        this.bmiResult = { value: (this.weight / (hm * hm)).toFixed(1), category: '', color: '' };
                        const v = parseFloat(this.bmiResult.value);
                        if (v < 18.5) { this.bmiResult.category = 'Underweight'; this.bmiResult.color = 'text-blue-500'; }
                        else if (v < 25) { this.bmiResult.category = 'Normal'; this.bmiResult.color = 'text-green-500'; }
                        else if (v < 30) { this.bmiResult.category = 'Overweight'; this.bmiResult.color = 'text-yellow-500'; }
                        else { this.bmiResult.category = 'Obese'; this.bmiResult.color = 'text-red-500'; }
                    }
                },
                // EMI
                cost: '', tenure: '', downPayment: '', emiResult: null,
                calcEMI() {
                    const P = (parseFloat(this.cost) || 0) - (parseFloat(this.downPayment) || 0);
                    const R = 0.085 / 12;
                    const N = parseInt(this.tenure) || 1;
                    if (P > 0 && R > 0 && N > 0) {
                        const emi = P * R * Math.pow(1 + R, N) / (Math.pow(1 + R, N) - 1);
                        this.emiResult = { monthly: Math.round(emi).toLocaleString(), total: Math.round(emi * N).toLocaleString(), interest: Math.round(emi * N - P).toLocaleString() };
                    }
                },
                // Due Date
                lmp: '', dueResult: null,
                calcDueDate() {
                    if (this.lmp) {
                        const lmpDate = new Date(this.lmp);
                        const due = new Date(lmpDate.getTime() + 280 * 24 * 60 * 60 * 1000);
                        const daysLeft = Math.max(0, Math.ceil((due - new Date()) / (1000 * 60 * 60 * 24)));
                        const weeks = Math.floor((280 - daysLeft) / 7);
                        this.dueResult = { date: due.toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' }), daysLeft, weeks };
                    }
                }
            }">
            <!-- Tab Buttons -->
            <div class="md:col-span-3 flex justify-center gap-2 mb-6">
                <button x-on:click="activeTab = 'bmi'" class="px-5 py-2 rounded-full text-sm font-medium transition-colors" :class="activeTab === 'bmi' ? 'bg-primary text-white' : 'bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-400 hover:bg-gray-200'">BMI Calculator</button>
                <button x-on:click="activeTab = 'emi'" class="px-5 py-2 rounded-full text-sm font-medium transition-colors" :class="activeTab === 'emi' ? 'bg-primary text-white' : 'bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-400 hover:bg-gray-200'">EMI Calculator</button>
                <button x-on:click="activeTab = 'due'" class="px-5 py-2 rounded-full text-sm font-medium transition-colors" :class="activeTab === 'due' ? 'bg-primary text-white' : 'bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-400 hover:bg-gray-200'">Due Date Calculator</button>
            </div>

            <!-- BMI Calculator -->
            <div x-show="activeTab === 'bmi'" class="md:col-span-3 bg-gray-50 dark:bg-gray-800 rounded-2xl p-8">
                <div class="max-w-md mx-auto space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Weight (kg)</label>
                        <input x-model="weight" type="number" min="1" max="500" placeholder="e.g. 70"
                            class="w-full px-4 py-2.5 rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary focus:border-transparent" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Height (cm)</label>
                        <input x-model="height" type="number" min="50" max="300" placeholder="e.g. 170"
                            class="w-full px-4 py-2.5 rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary focus:border-transparent" />
                    </div>
                    <button x-on:click="calcBMI()" class="w-full py-2.5 bg-primary hover:bg-primary-dark text-white font-medium rounded-xl transition-colors">Calculate BMI</button>
                    <template x-if="bmiResult">
                        <div class="text-center p-4 bg-white dark:bg-gray-900 rounded-xl">
                            <div class="text-4xl font-bold" :class="bmiResult.color" x-text="bmiResult.value"></div>
                            <div class="text-sm font-medium mt-1" :class="bmiResult.color" x-text="bmiResult.category"></div>
                            <div class="text-xs text-gray-400 mt-2">Normal range: 18.5 – 24.9</div>
                        </div>
                    </template>
                </div>
            </div>

            <!-- EMI Calculator -->
            <div x-show="activeTab === 'emi'" class="md:col-span-3 bg-gray-50 dark:bg-gray-800 rounded-2xl p-8">
                <div class="max-w-md mx-auto space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Treatment Cost (₹)</label>
                        <input x-model="cost" type="number" placeholder="e.g. 500000"
                            class="w-full px-4 py-2.5 rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary focus:border-transparent" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Down Payment (₹)</label>
                        <input x-model="downPayment" type="number" placeholder="e.g. 100000"
                            class="w-full px-4 py-2.5 rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary focus:border-transparent" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Tenure (months)</label>
                        <input x-model="tenure" type="number" placeholder="e.g. 24"
                            class="w-full px-4 py-2.5 rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary focus:border-transparent" />
                    </div>
                    <button x-on:click="calcEMI()" class="w-full py-2.5 bg-primary hover:bg-primary-dark text-white font-medium rounded-xl transition-colors">Calculate EMI</button>
                    <template x-if="emiResult">
                        <div class="text-center p-4 bg-white dark:bg-gray-900 rounded-xl space-y-2">
                            <div>
                                <div class="text-xs text-gray-400">Monthly EMI</div>
                                <div class="text-3xl font-bold text-primary">₹<span x-text="emiResult.monthly"></span></div>
                            </div>
                            <div class="flex justify-center gap-6 text-xs">
                                <div><span class="text-gray-400">Total Interest: </span><span class="text-gray-600 dark:text-gray-300">₹<span x-text="emiResult.interest"></span></span></div>
                                <div><span class="text-gray-400">Total Amount: </span><span class="text-gray-600 dark:text-gray-300">₹<span x-text="emiResult.total"></span></span></div>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            <!-- Due Date Calculator -->
            <div x-show="activeTab === 'due'" class="md:col-span-3 bg-gray-50 dark:bg-gray-800 rounded-2xl p-8">
                <div class="max-w-md mx-auto space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Last Menstrual Period (LMP)</label>
                        <input x-model="lmp" type="date"
                            class="w-full px-4 py-2.5 rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary focus:border-transparent" />
                    </div>
                    <button x-on:click="calcDueDate()" class="w-full py-2.5 bg-primary hover:bg-primary-dark text-white font-medium rounded-xl transition-colors">Calculate Due Date</button>
                    <template x-if="dueResult">
                        <div class="text-center p-4 bg-white dark:bg-gray-900 rounded-xl space-y-2">
                            <div class="text-3xl font-bold text-primary" x-text="dueResult.date"></div>
                            <div class="text-sm text-gray-500">
                                <span x-text="dueResult.weeks"></span> weeks completed · <span x-text="dueResult.daysLeft"></span> days remaining
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2 mt-2">
                                <div class="bg-primary h-2 rounded-full transition-all" :style="'width: ' + ((280 - dueResult.daysLeft) / 280 * 100) + '%'"></div>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </div>
</section>
