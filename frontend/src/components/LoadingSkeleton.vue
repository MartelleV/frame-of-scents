<template>
    <div class="row">
        <div v-for="i in skeletonCount" :key="i" class="col-12 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="placeholder-glow">
                        <span class="placeholder col-3 bg-secondary"></span>
                        <span class="placeholder col-2 bg-secondary mx-3"></span>
                        <span class="placeholder col-2 bg-secondary"></span>
                        <hr class="my-4">
                        <span class="placeholder col-4 bg-secondary"></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: 'LoadingSkeleton',
    props: {
        skeletonCount: {
            type: Number,
            default: 3
        }
    }
}
</script>

<style scoped>
.placeholder {
    border-radius: 4px;
}
</style>