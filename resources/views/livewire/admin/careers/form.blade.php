<div class="mx-auto max-w-3xl">
    <div class="admin-page-header">
        <div>
            <h1 class="admin-page-header__title">{{ $record->exists ?? false ? 'Edit' : 'New' }} Job Listing</h1>
            <p class="admin-page-header__subtitle">Create a job opening for your hospital.</p>
        </div>
    </div>

    <form wire:submit="save" class="card space-y-5 p-6">
        <div class="grid gap-5 sm:grid-cols-2">
            <div class="field sm:col-span-2">
                <label class="field__label" for="career-title">Job Title *</label>
                <input id="career-title" type="text" class="input" wire:model="form.title"
                    placeholder="e.g. Senior Cardiologist" />
                @error('form.title') <p class="field__error">{{ $message }}</p> @enderror
            </div>

            <div class="field">
                <label class="field__label" for="career-dept">Department</label>
                <input id="career-dept" type="text" class="input" wire:model="form.department"
                    placeholder="e.g. Cardiology" />
            </div>

            <div class="field">
                <label class="field__label" for="career-location">Location</label>
                <input id="career-location" type="text" class="input" wire:model="form.location"
                    placeholder="e.g. New Delhi" />
            </div>

            <div class="field">
                <label class="field__label" for="career-type">Employment Type</label>
                <select id="career-type" class="select" wire:model="form.type">
                    <option value="Full-time">Full-time</option>
                    <option value="Part-time">Part-time</option>
                    <option value="Contract">Contract</option>
                    <option value="Internship">Internship</option>
                </select>
            </div>

            <div class="field">
                <label class="field__label" for="career-salary">Salary Range</label>
                <input id="career-salary" type="text" class="input" wire:model="form.salary_range"
                    placeholder="e.g. ₹15–25 LPA" />
            </div>

            <div class="field sm:col-span-2">
                <label class="field__label" for="career-desc">Description *</label>
                <textarea id="career-desc" rows="5" class="textarea" wire:model="form.description"
                    placeholder="Describe the role, responsibilities, and what makes it exciting..."></textarea>
                @error('form.description') <p class="field__error">{{ $message }}</p> @enderror
            </div>

            <div class="field sm:col-span-2">
                <label class="field__label" for="career-reqs">Requirements</label>
                <textarea id="career-reqs" rows="4" class="textarea" wire:model="form.requirements"
                    placeholder="Qualifications, experience, skills required..."></textarea>
            </div>

            <div class="field">
                <label class="field__label">Visibility</label>
                <label class="flex items-center gap-2 mt-1">
                    <input type="checkbox" class="checkbox" wire:model="form.is_visible" />
                    <span class="text-sm text-content-muted">Show on careers page</span>
                </label>
            </div>
        </div>

        <div class="flex justify-end gap-3 border-t border-line pt-5">
            <a href="{{ route('admin.careers.index') }}" class="btn btn--ghost" wire:navigate>Cancel</a>
            <button type="submit" class="btn btn--primary">
                <x-ui.icon name="save" class="h-4.5 w-4.5" />
                {{ $record->exists ?? false ? 'Update' : 'Create' }} Listing
            </button>
        </div>
    </form>
</div>
