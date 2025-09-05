import { reactive } from 'vue';

const state = reactive({
  items: [], // { id, type: 'success'|'error'|'info', message }
});

let idCounter = 1;

function push(message, type = 'info', timeout = 4000) {
  const id = idCounter++;
  state.items.push({ id, type, message });
  if (timeout > 0) {
    setTimeout(() => remove(id), timeout);
  }
  return id;
}

function success(message, timeout = 4000) {
  return push(message, 'success', timeout);
}

function error(message, timeout = 5000) {
  return push(message, 'error', timeout);
}

function info(message, timeout = 4000) {
  return push(message, 'info', timeout);
}

function remove(id) {
  const idx = state.items.findIndex(t => t.id === id);
  if (idx !== -1) state.items.splice(idx, 1);
}

export const toast = { state, push, success, error, info, remove };

