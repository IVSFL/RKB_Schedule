<template>
  <EntryForm @submit="registerUser" />
</template>

<script>
import EntryForm from '@/components/template/EntryForm.vue';
import axios from 'axios';

export default{
  name: 'EntryView',
  components: {
    EntryForm
  },
  methods: {
    async registerUser(formData) {
      try {
        const response = await axios.post('http://127.0.0.1:8000/api/register', formData)
        console.log('Success', response.data)
      } catch(error) {
        console.error('ERROR', error)
      }
    }
  }
}

</script>

