<template>
  <EntryForm @submit="registerUser" />
</template>

<script>
import EntryForm from '@/components/template/EntryForm.vue';

export default{
  name: 'EntryView',
  components: {
    EntryForm
  },
}

</script>

