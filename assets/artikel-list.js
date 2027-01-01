const $ = (id) => document.getElementById(id);
const list = $('list');
const { base, csrf, admin } = list.dataset;
let timer, controller;

function el(tag, text = '', className = '') {
  const node = document.createElement(tag);
  node.textContent = text;
  node.className = className;
  return node;
}

function aksi(item) {
  const box = el('div', '', 'mt-3 flex gap-2');
  const edit = el('a', 'Ubah', 'btn-alt');
  edit.href = `${base}/artikel/ubah/${item.id}`;
  const form = el('form');
  form.method = 'post';
  form.action = `${base}/artikel/hapus`;
  for (const [name, value] of Object.entries({ csrf, id: item.id })) {
    const input = el('input');
    Object.assign(input, { type: 'hidden', name, value });
    form.append(input);
  }
  form.append(el('button', 'Hapus', 'btn-alt text-red-600'));
  form.addEventListener('submit', (ev) => {
    if (!confirm(`Hapus "${item.judul}"?`)) ev.preventDefault();
  });
  box.append(edit, form);
  return box;
}

async function load(page = 1) {
  controller?.abort();
  controller = new AbortController();
  $('status').textContent = 'Memuat data...';
  const params = new URLSearchParams({
    q: $('keyword').value.trim(), kategori: $('kategori').value, sort: $('sort').value, page
  });
  try {
    const res = await fetch(`${base}/api/artikel?${params}`, { signal: controller.signal });
    if (!res.ok) throw new Error(res.status === 401 ? 'Sesi berakhir, login kembali.' : `Gagal (HTTP ${res.status}).`);
    const result = await res.json();

    list.replaceChildren(...result.data.map((item) => {
      const card = el('article', '', 'rounded-xl bg-white p-4 shadow break-words');
      card.append(el('p', item.kategori, 'text-xs text-teal-700'), el('h2', item.judul, 'text-lg font-semibold'), el('p', item.isi));
      if (admin === '1') card.append(aksi(item));
      return card;
    }));
    $('status').textContent = result.total ? `${result.total} data ditemukan.` : 'Data tidak ditemukan.';

    const nav = $('pagination');
    nav.replaceChildren();
    for (let i = 1; result.pages > 1 && i <= result.pages; i++) {
      const button = el('button', i, i === result.page ? 'btn' : 'btn-alt');
      button.addEventListener('click', () => load(i));
      nav.append(button);
    }
  } catch (error) {
    if (error.name !== 'AbortError') $('status').textContent = error.message;
  }
}

$('keyword').addEventListener('input', () => {
  clearTimeout(timer);
  timer = setTimeout(load, 350);
});
$('kategori').addEventListener('change', () => load());
$('sort').addEventListener('change', () => load());
load();
