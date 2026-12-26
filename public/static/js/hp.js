/* beri setiap sel tabel judul kolomnya, supaya di HP bisa tampil sebagai kartu */
document.querySelectorAll('.content-body table').forEach(function (t) {
    var judul = [].map.call(t.querySelectorAll('thead th'), function (th) { return th.textContent.trim(); });
    if (!judul.length) return;
    t.classList.add('hp-kartu');
    t.querySelectorAll('tbody tr').forEach(function (tr) {
        [].forEach.call(tr.cells, function (td, i) { if (judul[i] && td.colSpan === 1) td.setAttribute('data-judul', judul[i]); });
    });
});
