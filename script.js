async function api(method, data) {
  const opts = { method, headers: { 'Content-Type': 'application/json' } };
  if (data) opts.body = JSON.stringify(data);
  const res = await fetch('api.php', opts);
  if (!res.ok) throw new Error('API error: ' + res.status);
  return res.json();
}

async function loadTodos() {
  try {
    const todos = await api('GET');
    const ul = document.getElementById('todos');
    ul.innerHTML = '';
    for (const t of todos) {
      const li = document.createElement('li');
      const cb = document.createElement('input');
      cb.type = 'checkbox';
      cb.checked = !!t.completed;
      cb.addEventListener('change', async () => {
        await api('PUT', { id: t.id, completed: cb.checked ? 1 : 0 });
        loadTodos();
      });
      li.appendChild(cb);

      const span = document.createElement('span');
      span.className = 'todo-title' + (t.completed ? ' completed' : '');
      span.textContent = t.title;
      li.appendChild(span);

      const del = document.createElement('button');
      del.className = 'small danger';
      del.textContent = 'Delete';
      del.addEventListener('click', async () => {
        if (!confirm('Delete this todo?')) return;
        await api('DELETE', { id: t.id });
        loadTodos();
      });
      li.appendChild(del);

      ul.appendChild(li);
    }
  } catch (err) {
    console.error(err);
    alert('Failed to load todos');
  }
}

document.getElementById('addForm').addEventListener('submit', async (e) => {
  e.preventDefault();
  const input = document.getElementById('title');
  const title = input.value.trim();
  if (!title) return;
  try {
    await api('POST', { title });
    input.value = '';
    loadTodos();
  } catch (err) {
    console.error(err);
    alert('Failed to add todo');
  }
});

// Initial load
loadTodos();
