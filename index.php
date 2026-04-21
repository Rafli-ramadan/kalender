<!DOCTYPE html>
<html>
<head>
<title>Kalender 2026</title>

<style>
    .dark {
  background: #121212;
  color: white;
}

.dark .month {
  background: #1e1e1e;
  color: white;
}

.dark input {
  background: #333;
  color: white;
}

.dark button {
  background: #333;
  color: white;
}

.dark #hasil div {
  background: #1e1e1e !important;
  color: white !important;
}

body {
  font-family: 'Segoe UI', sans-serif;
  background: linear-gradient(to right, #4facfe, #00f2fe);
  margin: 0;
  padding: 0;
  text-align: center;
}

h1 {
  color: white;
  margin-top: 20px;
}

input {
  padding: 10px;
  width: 250px;
  border-radius: 20px;
  border: none;
  outline: none;
}

button {
  padding: 10px 20px;
  border: none;
  border-radius: 20px;
  background: #fff;
  cursor: pointer;
  margin-left: 10px;
  font-weight: bold;
}

button:hover {
  background: #ddd;
}

#hasil {
  margin: 20px;
  color: white;
}

.calendar {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 20px;
  padding: 20px;
}

.month {
  background: white;
  border-radius: 15px;
  padding: 10px;
  box-shadow: 0 5px 15px rgba(0,0,0,0.2);
  transition: transform 0.2s;
}

.month:hover {
  transform: scale(1.05);
}

.days, .dates {
  display: grid;
  grid-template-columns: repeat(7, 1fr);
}

.days div {
  font-weight: bold;
  font-size: 12px;
}

.dates div {
  padding: 8px;
  margin: 2px;
  border-radius: 8px;
  cursor: pointer;
  transition: 0.2s;
}

.dates div:hover {
  background: #ddd;
}

/* warna */
.minggu { background: #ff4d4d; color: white; }
.libur_nasional { background: #ff4d4d; color: white; }
.libur_panjang { background: orange; }
.penting { background: #4da6ff; color:white; }
.kegiatan { background: #33cc33; color:white; }
.ujian { background: purple; color:white; }

/* hari ini */
.hari_ini {
  border: 2px solid black;
}
</style>

</head>
<body>

<h1>📅 Kalender Pendidikan 2026</h1>
<p style="color:white;">Sistem Informasi Kalender Sekolah</p>
<button onclick="toggleDarkMode()" id="darkBtn">🌙 Dark Mode</button>

<!-- SEARCH -->
<div style="margin:20px;">
  <input type="text" id="search" placeholder="🔍 Cari event...">
  <button onclick="cari()">Cari</button>
</div>

<h2 style="color:white;">   Tambah Event</h2>

<div style="margin:20px;">
  <input type="text" id="title" placeholder="Judul Event"><br><br>
  <input type="date" id="date"><br><br>

  <select id="type">
    <option value="libur_nasional">Libur Nasional</option>
    <option value="kegiatan">Kegiatan</option>
    <option value="ujian">Ujian</option>
    <option value="penting">Penting</option>
  </select><br><br>

  <input type="text" id="desc" placeholder="Deskripsi"><br><br>

  <button onclick="tambah()">Simpan</button>
</div>

<div id="hasil"></div>

<div class="calendar" id="calendar"></div>


<script>
    function tambah(){
  let title = document.getElementById("title").value;
  let date = document.getElementById("date").value;
  let type = document.getElementById("type").value;
  let desc = document.getElementById("desc").value;

  fetch("tambah_event.php", {
    method: "POST",
    headers: {
      "Content-Type": "application/x-www-form-urlencoded"
    },
    body: `title=${title}&date=${date}&type=${type}&description=${desc}`
  })
  .then(res => res.text())
  .then(res => {
    alert("Event berhasil ditambah!");
    location.reload();
  });
}

    function toggleDarkMode(){
  document.body.classList.toggle("dark");

  if(document.body.classList.contains("dark")){
    localStorage.setItem("mode", "dark");
    document.getElementById("darkBtn").innerText = "☀️ Light Mode";
  } else {
    localStorage.setItem("mode", "light");
    document.getElementById("darkBtn").innerText = "🌙 Dark Mode";
  }
}

window.onload = function(){
  let mode = localStorage.getItem("mode");

  if(mode === "dark"){
    document.body.classList.add("dark");
    document.getElementById("darkBtn").innerText = "☀️ Light Mode";
  }
}

    function lihat(tanggal){
  let data = globalEvents.find(e => e.date === tanggal);

  if(data){
    alert(
      "Judul: " + data.title + "\n" +
      "Tanggal: " + data.date + "\n" +
      "Jenis: " + data.type
    );
  } else {
    alert("Tidak ada event");
  }
}
const months = ["Jan","Feb","Mar","Apr","Mei","Jun","Jul","Ags","Sep","Okt","Nov","Des"];
const hari = ["Min","Sen","Sel","Rab","Kam","Jum","Sab"];

let globalEvents = [];

async function loadEvents(){
  let res = await fetch("get_events.php");
  let data = await res.json();
  globalEvents = data;
  return data;
}

async function generate(year){
  let events = await loadEvents();
  let cal = document.getElementById("calendar");

  for(let m=0; m<12; m++){
    let div = document.createElement("div");
    div.className = "month";

    div.innerHTML = `
      <h3>${months[m]} ${year}</h3>
      <div class="days">
        ${hari.map(h => `<div>${h}</div>`).join("")}
      </div>
      <div class="dates" id="m${m}"></div>
    `;

    cal.appendChild(div);

    let el = document.getElementById("m"+m);

    let first = new Date(year,m,1).getDay();
    let last = new Date(year,m+1,0).getDate();

    for(let i=0;i<first;i++) el.innerHTML += "<div></div>";

    for(let d=1; d<=last; d++){
      let dateStr = `${year}-${String(m+1).padStart(2,'0')}-${String(d).padStart(2,'0')}`;
      let ev = events.find(e => e.date === dateStr);

      let day = new Date(year,m,d).getDay();
      let cls = day == 0 ? "minggu" : "";

      if(ev) cls = ev.type;

      el.innerHTML += `<div class="${cls}" onclick="lihat('${dateStr}')" title="${ev ? ev.title : ''}">${d}</div>`;
    }
  }
}

function cari(){
  let keyword = document.getElementById("search").value.toLowerCase();
  let hasil = document.getElementById("hasil");

  let filter = globalEvents.filter(e =>
    e.title.toLowerCase().includes(keyword) ||
    e.type.toLowerCase().includes(keyword)
  );

  hasil.innerHTML = "<h3>Hasil Pencarian:</h3>";

  if(filter.length == 0){
    hasil.innerHTML += "Tidak ditemukan";
    return;
  }

  filter.forEach(e=>{
    hasil.innerHTML += `
  <div style="
    background:white;
    margin:10px;
    padding:10px;
    border-radius:10px;
    color:black;
  ">
    <b>${e.title}</b><br>
    📅 ${e.date}<br>
    🏷️ ${e.type}
  </div>
`;
  });
}

generate(2026);
</script>

</body>
</html>