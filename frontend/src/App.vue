<template>
    <div class="d-flex flex-column min-vh-100">
        <navbar-component></navbar-component>
        <main class="flex-grow-1">
            <router-view></router-view>
        </main>
        <footer-component></footer-component>
    </div>
</template>

<script>
import NavbarComponent from './components/NavbarComponent.vue'
import FooterComponent from './components/FooterComponent.vue'

export default {
    components: {
        NavbarComponent,
        FooterComponent
    }
}
</script>

<style>
body {
    font-family: Inter, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
}
</style>