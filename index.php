<!doctype html>
<html lang="vi">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Khám phá kho sách — Thư Viện Sách</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<style>
:root{--bs-primary:#2865dc;--bs-body-color:#27364c;--bs-body-font-family:"Be Vietnam Pro",sans-serif}
body{background:#f7f9fd;font-size:13px}
.site-container{max-width:1320px}
.navbar{min-height:88px}
.brand-icon{display:grid;place-items:center;color:#fff;background:#2865dc;border-radius:12px;width:43px;height:43px;font-size:23px;box-shadow:0 3px 10px #2865dc30}
.brand-text{font-size:19px;font-weight:800;letter-spacing:-.5px;color:#243b60}
.nav-link{font-size:13px;color:#586273}
.btn-primary{--bs-btn-bg:#2865dc;--bs-btn-border-color:#2865dc;--bs-btn-hover-bg:#1d50b4;--bs-btn-hover-border-color:#1d50b4}
.btn-soft{background:#eef3ff;color:#205dbb;border:0;font-weight:600}.btn-soft:hover{background:#dce8ff;color:#205dbb}
.breadcrumb{font-size:12px;--bs-breadcrumb-divider:"/"}.breadcrumb a{text-decoration:none;color:#84909d}
.eyebrow{letter-spacing:3px;color:#84909d;font-size:10px}
h1{font-size:32px;letter-spacing:-1px;font-weight:800;color:#253347}
.muted{color:#88919e}
.summary{background:linear-gradient(110deg,#edf2ff,#f1f5ff);border:1px solid #e9effc;border-radius:12px;min-height:115px;position:relative;overflow:hidden}
.summary-icon{width:54px;height:54px;background:white;border-radius:14px;display:grid;place-items:center;font-size:25px;color:#356ab7}
.summary-stat{text-align:center;min-width:132px;border-left:1px solid #dfe6f5}
.summary-stat strong{display:block;color:#416baa;font-size:26px;line-height:1.2}
.summary-stat small{display:block;margin-top:10px;color:#8a98ac;font-size:11px}
.summary-stars{position:absolute;right:10px;bottom:-40px;font-size:120px;color:#e5ebfe;transform:rotate(-20deg);pointer-events:none}
.filters{background:white;border:1px solid #e8ebef;border-radius:10px}
.filters .form-control,.filters .input-group-text{background:#f8fafc;border-color:#e4e9ef;min-height:44px;font-size:12px}
.filters .input-group-text{color:#84909d}
.filters .form-select{font-size:12px}
.filters .form-check-label{font-size:11px;white-space:nowrap}
.view-btn{width:32px;height:32px;border:1px solid transparent;border-radius:7px;background:transparent;color:#8794a4}
.view-btn.active{background:white;border-color:#e5eaf0;color:#2865dc}
.book-card{background:#fff;border:1px solid #e5e9ee;border-radius:11px;overflow:hidden;box-shadow:0 7px 22px #24344a08;height:100%;transition:transform .2s,box-shadow .2s}
.book-card:hover{transform:translateY(-3px);box-shadow:0 12px 28px #24344a15}
.book-cover{height:475px;display:flex;flex-direction:column;align-items:center;justify-content:center;text-align:center;position:relative;overflow:hidden;padding:35px}
.cover-author{font-size:10px;letter-spacing:4px;text-transform:uppercase;z-index:1}
.cover-title{font-size:29px;line-height:1.32;letter-spacing:-1px;font-weight:600;max-width:300px;margin:22px 0 9px;z-index:1}
.cover-subtitle{text-transform:uppercase;font-size:8px;letter-spacing:3px;z-index:1}
.cover-publisher{position:absolute;bottom:20px;font-size:8px;letter-spacing:2px;z-index:1}
.cover-0{background:#203f4c;color:#f1e3bc}.cover-0:before{content:"";position:absolute;width:220px;height:220px;border:1px solid #54707380;border-radius:50%;top:5%;right:-65px}.cover-0:after{content:"";position:absolute;border-left:105px solid transparent;border-right:105px solid transparent;border-bottom:180px solid #61745e55;right:-50px;top:20%}.cover-0 .cover-title{font-family:Georgia,serif;font-style:italic}
.cover-1{background:#eeeae3;color:#2d3334}.cover-1:before{content:"";position:absolute;width:125px;height:125px;background:#ffffff70;border-radius:50%;top:-26px;left:-25px}
.cover-2{background:#e2eef4;color:#28516c}.cover-2:after{content:"";position:absolute;width:160px;height:160px;border:1px solid #cadfe9;border-radius:50%;right:-55px;bottom:-55px}
.cover-3{background:#e9d9cd;color:#59453a}.cover-3:before{content:"";position:absolute;inset:0;background:repeating-linear-gradient(90deg,transparent 0 65px,#8f675015 67px 70px)}
.cover-4{background:#e4e9da;color:#465845}
.cover-5{background:#f2e9d8;color:#6d533b}.cover-5:before{content:"";position:absolute;inset:18px;border:1px solid #cfb991}
.cover-6{background:#dce6e6;color:#345a62}.cover-7{background:#e9e1ef;color:#5a4e72}
.cover-8{background:#ece8e1;color:#51443c}.cover-9{background:#dfe6f2;color:#39567f}
.cover-10{background:#ece4dc;color:#745b4c}.cover-11{background:#dce8de;color:#3f624c}
.cover-12{background:#e7e4ee;color:#565070}.cover-13{background:#e6e4dd;color:#595849}
.book-info{padding:21px 22px 14px}
.category-tag{font-size:10px;padding:6px 8px;border-radius:5px;background:#f1eefa;color:#7d66a4;display:inline-block;margin-bottom:13px}
.book-item:nth-child(3n+2) .category-tag{background:#e9f3f9;color:#557a95}
.book-item:nth-child(3n) .category-tag{background:#faf3e6;color:#a1884b}
.book-info h2{font-size:16px;font-weight:800;margin-bottom:11px;line-height:1.45;letter-spacing:-.35px}
.book-author,.book-description{font-size:11px;color:#8b9199;line-height:1.7}
.book-author{margin-bottom:16px}.book-description{min-height:42px;margin:0}
.book-footer{margin-top:17px;padding-top:15px;border-top:1px solid #edf0f3;display:flex;justify-content:space-between;align-items:center;gap:8px}
.availability{color:#368677;font-size:10px;white-space:nowrap}.availability:before{content:"";display:inline-block;width:6px;height:6px;background:#5ab6a3;border-radius:50%;vertical-align:middle;margin-right:7px}
.borrow-btn{font-size:10px;padding:10px 12px;white-space:nowrap}
#books.list-mode>.book-item{width:100%}
#books.list-mode .book-card{display:flex;min-height:220px}
#books.list-mode .book-cover{width:170px;min-width:170px;height:auto;min-height:220px;padding:14px}
#books.list-mode .cover-title{font-size:15px;margin:12px 0}
#books.list-mode .cover-author{font-size:7px;letter-spacing:2px}
#books.list-mode .book-info{flex:1;display:flex;flex-direction:column}
#books.list-mode .book-footer{margin-top:auto}
@media(max-width:991.98px){.summary-stat{min-width:90px}.book-cover{height:390px}}
@media(max-width:767.98px){.navbar{min-height:70px}.summary-stat{border-left:0;border-top:1px solid #e1e8f5;padding-top:12px}h1{font-size:27px}}
@media(max-width:575.98px){.book-cover{height:365px}#books.list-mode .book-cover{width:115px;min-width:115px}#books.list-mode .cover-title{font-size:12px}#books.list-mode .book-info{padding:14px}.book-footer{flex-wrap:wrap}}
</style>
</head>
<body>
<header class="bg-white border-bottom"><nav class="navbar navbar-expand-md container site-container px-3 px-xl-0">
<a class="navbar-brand d-flex align-items-center gap-3 me-5" href="index.php"><span class="brand-icon"><i class="bi bi-book-half"></i></span><span class="brand-text">Thư Viện Sách</span></a>
<button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#nav" aria-controls="nav" aria-expanded="false" aria-label="Mở menu"><span class="navbar-toggler-icon"></span></button>
<div class="collapse navbar-collapse" id="nav"><ul class="navbar-nav gap-md-3 mb-3 mb-md-0">
<li class="nav-item"><a class="nav-link" href="index.php"><i class="bi bi-journals me-2"></i>Sách</a></li>
<li class="nav-item"><a class="nav-link" href="documents/index.php"><i class="bi bi-file-earmark-text me-2"></i>Tài liệu số</a></li>
</ul><div class="d-flex gap-2 ms-md-auto"><a class="btn btn-soft px-3 py-2" href="auth/login.php">Đăng nhập</a><a class="btn btn-primary px-3 py-2" href="auth/register.php">Đăng ký</a></div></div>
</nav></header>
<main class="container site-container px-3 px-xl-0 pb-5">
<nav aria-label="breadcrumb" class="mt-4 mb-4"><ol class="breadcrumb align-items-center gap-2 mb-0"><li class="breadcrumb-item"><a href="index.php" aria-label="Trang chủ"><i class="bi bi-house-door"></i></a></li><li class="breadcrumb-item active" aria-current="page">Sách</li></ol></nav>
<section class="mb-4"><p class="eyebrow mb-2">MỖI TRANG SÁCH, MỘT THẾ GIỚI MỚI</p><h1 class="mb-3">Khám phá kho sách</h1><p class="muted mb-0">Tìm kiếm và đăng ký mượn sách trong thư viện.</p></section>
<section class="summary p-4 mb-4 d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-4" aria-label="Tổng quan thư viện">
<div class="d-flex align-items-center gap-3 position-relative"><span class="summary-icon flex-shrink-0"><i class="bi bi-book"></i></span><div><div class="fw-semibold mb-2" style="color:#254064">Tri thức luôn ở quanh bạn</div><div class="muted" style="font-size:11px">Tra cứu nhanh theo tên sách, tác giả hoặc thể loại.</div></div></div>
<div class="d-flex flex-wrap justify-content-around position-relative"><div class="summary-stat px-3 px-lg-4"><strong>14</strong><small>Đầu sách</small></div><div class="summary-stat px-3 px-lg-4"><strong>61</strong><small>Tổng số bản</small></div><div class="summary-stat px-3 px-lg-4"><strong>48</strong><small>Bản sẵn có</small></div></div><i class="bi bi-stars summary-stars" aria-hidden="true"></i>
</section>
<section class="filters p-3 mb-4" aria-label="Tìm kiếm và bộ lọc"><div class="row g-3 align-items-center">
<div class="col-12 col-lg-7"><label class="visually-hidden" for="search">Tìm kiếm sách</label><div class="input-group"><span class="input-group-text border-end-0"><i class="bi bi-search"></i></span><input id="search" type="search" class="form-control border-start-0" placeholder="Tên sách, tác giả, ISBN hoặc mã nội bộ" autocomplete="off"></div></div>
<div class="col-12 col-md-7 col-lg-3"><label class="visually-hidden" for="category">Thể loại</label><select id="category" class="form-select border-0 text-secondary"><option value="">Lọc theo thể loại (tất cả)</option><option>Kỹ năng</option><option>Tiểu thuyết</option><option>Lập trình</option><option>Kinh doanh</option><option>Khoa học</option><option>Phát triển bản thân</option><option>Lịch sử</option></select></div>
<div class="col-12 col-md-5 col-lg-2"><div class="form-check form-switch d-flex align-items-center gap-2"><input class="form-check-input mt-0" role="switch" id="available" type="checkbox"><label class="form-check-label" for="available">Chỉ hiện sách còn bản</label></div></div>
</div></section>
<div class="d-flex justify-content-between align-items-center mb-3"><p class="muted mb-0" style="font-size:12px">Tìm thấy <strong id="count" class="text-body">14 cuốn sách</strong></p><div class="d-flex align-items-center gap-2"><span class="muted me-1" style="font-size:11px">Hiển thị</span><button id="gridBtn" class="view-btn active" type="button" aria-label="Dạng lưới" aria-pressed="true"><i class="bi bi-grid"></i></button><button id="listBtn" class="view-btn" type="button" aria-label="Dạng danh sách" aria-pressed="false"><i class="bi bi-list-ul"></i></button></div></div>
<div id="books" class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4" aria-live="polite"></div>
<div id="empty" class="text-center py-5 d-none"><i class="bi bi-search display-5 text-secondary"></i><h2 class="h5 mt-3">Không tìm thấy sách phù hợp</h2><p class="muted">Thử từ khóa hoặc thể loại khác.</p></div>
</main>
<div class="modal fade" id="demoModal" tabindex="-1" aria-labelledby="demoTitle" aria-hidden="true"><div class="modal-dialog modal-dialog-centered"><div class="modal-content"><div class="modal-header"><h2 id="demoTitle" class="modal-title fs-5">Bản xem trước giao diện</h2><button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Đóng"></button></div><div class="modal-body">Chức năng mượn sách chưa được kết nối với hệ thống. Đây là trang HTML mẫu.</div><div class="modal-footer"><button class="btn btn-primary" type="button" data-bs-dismiss="modal">Đã hiểu</button></div></div></div></div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
<script>
const data=[
["How to Win Friends and Influence People","Dale Carnegie","Kỹ năng","Những nguyên tắc giao tiếp và xây dựng quan hệ.",6,8,"Pocket Books","How to Win<br>Friends and..."],
["Cho Tôi Xin Một Vé Đi Tuổi Thơ","Nguyễn Nhật Ánh","Tiểu thuyết","Câu chuyện tuổi thơ qua góc nhìn hồn nhiên.",6,6,"NXB Trẻ","Cho Tôi Xin Một<br>Vé Đi Tuổi Thơ..."],
["Clean Code","Robert C. Martin","Lập trình","Hướng dẫn viết mã rõ ràng và dễ bảo trì.",3,4,"Prentice Hall","Clean Code"],
["Nhà Giả Kim","Paulo Coelho","Tiểu thuyết","Hành trình theo đuổi ước mơ và vận mệnh.",5,6,"NXB Hội Nhà Văn","Nhà Giả Kim"],
["Atomic Habits","James Clear","Phát triển bản thân","Những thay đổi nhỏ tạo nên kết quả lớn.",4,5,"Avery","Atomic Habits"],
["Đắc Nhân Tâm","Dale Carnegie","Kỹ năng","Nghệ thuật ứng xử và kết nối với mọi người.",4,5,"NXB Tổng Hợp","Đắc Nhân Tâm"],
["The Lean Startup","Eric Ries","Kinh doanh","Phương pháp xây dựng và phát triển sản phẩm.",3,4,"Crown Business","The Lean Startup"],
["Tôi Thấy Hoa Vàng Trên Cỏ Xanh","Nguyễn Nhật Ánh","Tiểu thuyết","Những ký ức tuổi thơ đầy cảm xúc.",3,4,"NXB Trẻ","Tôi Thấy Hoa Vàng<br>Trên Cỏ Xanh"],
["The Pragmatic Programmer","Andrew Hunt, David Thomas","Lập trình","Tư duy và kỹ năng của lập trình viên thực dụng.",2,3,"Addison-Wesley","The Pragmatic Programmer"],
["A Brief History of Time","Stephen Hawking","Khoa học","Khám phá vũ trụ, không gian và thời gian.",3,4,"Bantam Books","A Brief History<br>of Time"],
["Sapiens: Lược Sử Loài Người","Yuval Noah Harari","Lịch sử","Câu chuyện phát triển của nhân loại.",2,3,"Harper","Sapiens"],
["Rich Dad Poor Dad","Robert T. Kiyosaki","Kinh doanh","Những bài học về tài chính cá nhân.",3,4,"Plata Publishing","Rich Dad Poor Dad"],
["Deep Work","Cal Newport","Phát triển bản thân","Rèn luyện khả năng tập trung sâu.",2,3,"Grand Central Publishing","Deep Work"],
["The 7 Habits of Highly Effective People","Stephen R. Covey","Kỹ năng","Bảy thói quen để phát triển hiệu quả bản thân.",2,2,"Free Press","The 7 Habits"]
];
const escapeHtml=s=>String(s).replace(/[&<>"']/g,c=>({"&":"&amp;","<":"&lt;",">":"&gt;",'"':"&quot;","'":"&#39;"}[c]));
document.getElementById("books").innerHTML=data.map((b,i)=>'<article class="col book-item" data-category="'+escapeHtml(b[2])+'" data-available="'+b[4]+'" data-search="'+escapeHtml(b[0]+" "+b[1]+" "+b[2])+'"><div class="book-card"><div class="book-cover cover-'+i+'"><span class="cover-author">'+escapeHtml(b[1])+'</span><div class="cover-title">'+b[7]+'</div><span class="cover-subtitle">'+escapeHtml(b[2])+'</span><span class="cover-publisher">'+escapeHtml(b[6])+'</span></div><div class="book-info"><span class="category-tag">'+escapeHtml(b[2])+'</span><h2>'+escapeHtml(b[0])+'</h2><p class="book-author"><i class="bi bi-person me-2"></i>'+escapeHtml(b[1])+'</p><p class="book-description">'+escapeHtml(b[3])+'</p><div class="book-footer"><span class="availability">Còn '+b[4]+'/'+b[5]+' bản</span><button class="btn btn-soft borrow-btn" type="button" data-bs-toggle="modal" data-bs-target="#demoModal"><i class="bi bi-bookmark-plus me-1"></i> Mượn sách</button></div></div></div></article>').join("");
const cards=[...document.querySelectorAll(".book-item")],search=document.getElementById("search"),category=document.getElementById("category"),available=document.getElementById("available");
const normalize=s=>s.normalize("NFD").replace(/[\u0300-\u036f]/g,"").replace(/đ/g,"d").replace(/Đ/g,"D").toLowerCase();
function filter(){const q=normalize(search.value.trim());let n=0;for(const card of cards){const ok=normalize(card.dataset.search).includes(q)&&(!category.value||card.dataset.category===category.value)&&(!available.checked||Number(card.dataset.available)>0);card.classList.toggle("d-none",!ok);if(ok)n++}document.getElementById("count").textContent=n+" cuốn sách";document.getElementById("empty").classList.toggle("d-none",n!==0)}
search.addEventListener("input",filter);category.addEventListener("change",filter);available.addEventListener("change",filter);
function view(list){document.getElementById("books").classList.toggle("list-mode",list);for(const [id,active] of [["gridBtn",!list],["listBtn",list]]){const b=document.getElementById(id);b.classList.toggle("active",active);b.setAttribute("aria-pressed",String(active))}}
document.getElementById("gridBtn").addEventListener("click",()=>view(false));document.getElementById("listBtn").addEventListener("click",()=>view(true));
</script>
</body></html>