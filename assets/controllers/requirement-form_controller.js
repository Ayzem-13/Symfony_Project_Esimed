import { Controller } from '@hotwired/stimulus';

/**
 * Requirement Form Controller
 *
 * Used in: templates/requirement/_form.html.twig
 *
 * Manages the requirement form behavior:
 * - Disables and clears the category field when type is 'functional'
 * - Enables the category field when type is 'non_functional'
 */
export default class extends Controller {
    static targets = ['type', 'category'];

    connect() {
        this.toggleCategory();
    }

    /**
     * Toggle category field based on requirement type
     * Called on page load (connect) and when type field changes
     */
    toggleCategory() {
        const typeValue = this.typeTarget.value;

        if (typeValue === 'functional') {
            // Disable and clear category for functional requirements
            this.categoryTarget.disabled = true;
            this.categoryTarget.value = '';
        } else {
            // Enable category for non-functional requirements
            this.categoryTarget.disabled = false;
        }
    }
}
