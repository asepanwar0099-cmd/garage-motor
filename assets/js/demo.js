const units = [
  {merk:'Honda',model:'CRF150L',tahun:2024,velg:'Trail Ori 21-18',kondisi:'Baru',harga:34500000,status:'READY STOCK',image:'assets/img/crf150l-real.jpg',wa:'Halo Garage Motor, saya tertarik Honda CRF150L tahun 2024 dengan harga Rp34.500.000'},
  {merk:'Kawasaki',model:'KLX 150 BF SE',tahun:2023,velg:'Trail Ori 21-18',kondisi:'Bekas Mulus',harga:29500000,status:'READY STOCK',image:'assets/img/klx-real.jpg',wa:'Halo Garage Motor, saya tertarik Kawasaki KLX 150 BF SE tahun 2023 dengan harga Rp29.500.000'},
  {merk:'Yamaha',model:'WR155R',tahun:2024,velg:'Trail Ori 21-18',kondisi:'Baru',harga:37000000,status:'REKONDISI',image:'assets/img/wr155r-real.png',wa:'Halo Garage Motor, saya tertarik Yamaha WR155R tahun 2024 dengan harga Rp37.000.000'}
];

function rupiah(value) {
  return 'Rp ' + Number(value).toLocaleString('id-ID');
}

function renderUnits(items) {
  const grid = document.getElementById('unitGrid');
  grid.innerHTML = items.map((unit) => `
    <div class="col-md-6 col-lg-4">
      <article class="unit-card glass h-100">
        <div class="unit-image">
          <img src="${unit.image}" alt="${unit.merk} ${unit.model}">
          <span class="status-badge ${unit.status === 'READY STOCK' ? 'ready' : 'booking'}">${unit.status}</span>
        </div>
        <div class="p-3">
          <small class="text-secondary">${unit.tahun} · ${unit.velg}</small>
          <h3>${unit.merk} ${unit.model}</h3>
          <div class="price">${rupiah(unit.harga)}</div>
          <a class="btn btn-lime w-100 mt-3" target="_blank" rel="noopener" href="https://wa.me/6281234567890?text=${encodeURIComponent(unit.wa)}">
            <i class="bi bi-whatsapp"></i> KONSULTASI
          </a>
        </div>
      </article>
    </div>`).join('');
}

function applyFilter() {
  const merk = document.getElementById('filterMerk').value;
  const velg = document.getElementById('filterVelg').value;
  const min = Number(document.getElementById('filterMin').value || 0);
  const max = Number(document.getElementById('filterMax').value || Infinity);
  renderUnits(units.filter((unit) =>
    (!merk || unit.merk === merk) &&
    (!velg || unit.velg === velg) &&
    unit.harga >= min &&
    unit.harga <= max
  ));
}

function calculateCredit() {
  const price = Number(document.getElementById('creditUnit').value);
  const down = Number(document.getElementById('creditDp').value || 0);
  const tenor = Number(document.querySelector('input[name="tenor"]:checked').value);
  const principal = Math.max(price - down, 0);
  document.getElementById('creditResult').textContent = rupiah((principal * 1.08) / tenor);
}

document.addEventListener('DOMContentLoaded', () => {
  renderUnits(units);
  ['filterMerk','filterVelg','filterMin','filterMax'].forEach((id) => document.getElementById(id).addEventListener('input', applyFilter));
  document.getElementById('resetFilter').addEventListener('click', () => {
    document.getElementById('catalogFilter').reset();
    applyFilter();
  });
  ['creditUnit','creditDp'].forEach((id) => document.getElementById(id).addEventListener('input', calculateCredit));
  document.querySelectorAll('input[name="tenor"]').forEach((radio) => radio.addEventListener('change', calculateCredit));
  calculateCredit();
});
