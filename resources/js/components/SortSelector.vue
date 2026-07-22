<template>
  <div>
    <select v-model="selected" @change="updateSort">
      <option value="name">Name</option>
      <option value="price">Price</option>
      <option value="rating">Rating</option>
    </select>
  </div>
</template>

<script>
export default {
  name: "SortSelector",
  data() {
    return {
      selected: "name",
    };
  },
  methods: {
    updateSort() {
      this.$emit("sort-changed", this.selected);
    },
  },
};
</script>

<style scoped>
select {
  padding: 5px;
}
</style>
