/** @type {import('stylelint').Config} */
export default {
    extends: ['stylelint-config-standard'],

    rules: {
        'at-rule-no-unknown': [
            true,
            {
                ignoreAtRules: [
                    'theme',
                    'source',
                    'utility',
                    'variant',
                    'custom-variant',
                    'plugin',
                    'reference',
                    'apply',
                    'layer',
                ],
            },
        ],
        'import-notation': null,
        'declaration-no-important': true,
        'selector-class-pattern': '^([a-z][a-z0-9]*)(-[a-z0-9]+)*(__[a-z][a-z0-9-]*)?(--[a-z][a-z0-9-]*)?$',
        'selector-id-pattern': '^([a-z][a-z0-9]*)(-[a-z0-9]+)*$',
    },

    overrides: [
        {
            files: ['resources/css/base/accessibility.css', 'resources/css/utilities/animations.css'],
            rules: {
                // Reduced-motion and [x-cloak] overrides legitimately need !important.
                'declaration-no-important': null,
            },
        },
    ],
};
