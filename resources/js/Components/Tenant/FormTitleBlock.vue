<template>
  <div class="text-center my-4">
    <h3 class="font-moul text-xl">{{ kh }}</h3>
    <h4 class="font-bold text-sm tracking-wide mt-1">{{ en }}</h4>
  </div>
</template>

<script>
export default {
  name: 'FormTitleBlock',
  props: { kh: String, en: String },
}
</script>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Moul&display=swap');
.font-moul { font-family: 'Moul', serif; }
</style>
