<template>
  <AppNavbar />
  <router-view />
</template>

<script>
import AppNavbar from './components/template/AppNavbar.vue';

export default {
  name: 'App',
  components: {
    AppNavbar
  }
}

</script>

