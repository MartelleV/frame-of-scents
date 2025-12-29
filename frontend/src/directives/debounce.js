// debounce.js
// This custom directive applies "debounce" (delay the execution of) input events, which helps with performance.
// Useful to delay function calls (e.g., filtering products) until the user stops typing for 500ms.

export default {
    mounted(el, binding) {
        let timeout

        // Listen for input events on the element
        el.addEventListener('input', (e) => {
            // Clear the previous timer if the user keeps typing
            clearTimeout(timeout)

            // Set a new timeout: wait 500ms, then call the provided method
            timeout = setTimeout(() => {
                // Call the passed method with the input value
                binding.value(e.target.value)
            }, 500)
        })
    }
}