// focus.js
// This custom directive sets focus to the element as soon as it is mounted in the DOM.
// I used it to automatically focus input fields for better UX.

export default {
    mounted(el) {
        // Call the native focus method on the element after it’s inserted into the DOM.
        el.focus()
    }
}