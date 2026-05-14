<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>E-Learning Viewer</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Thai:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
  * { font-family: 'IBM Plex Sans Thai', sans-serif; }
  .fade-in { animation: fadeIn 0.4s ease forwards; }
  @keyframes fadeIn { from { opacity:0; transform:translateY(12px); } to { opacity:1; transform:translateY(0); } }
  .card-hover { transition: all 0.2s ease; }
  .card-hover:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(0,0,0,0.08); }
  input[type=number]::-webkit-inner-spin-button { -webkit-appearance: none; }
  ::-webkit-scrollbar { width: 6px; } ::-webkit-scrollbar-track { background: #f1f5f9; } ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 99px; }
</style>
</head>
<body class="bg-slate-50 min-h-screen">

<!-- ======= LOGIN PAGE ======= -->
<div id="page-login" class="min-h-screen flex items-center justify-center p-4">
  <div class="w-full max-w-md fade-in">

    <div class="text-center mb-10">
      <div class="inline-flex items-center justify-center w-16 h-16 rounded-3xl bg-indigo-600 mb-5 shadow-lg shadow-indigo-200">
        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
        </svg>
      </div>
      <h1 class="text-3xl font-bold text-slate-800">E-Learning Viewer</h1>
      <p class="text-slate-500 mt-2 text-sm">เข้าสู่ระบบเพื่อดู Quiz และ Video</p>
    </div>

    <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-8">
      <div class="space-y-5">

        <div>
          <label class="block text-sm font-semibold text-slate-700 mb-2">รหัสนักศึกษา</label>
          <div class="relative">
            <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
            </svg>
            <input id="inp-student" type="text" placeholder="เช่น 6711679168334"
              class="w-full pl-10 pr-4 py-3 rounded-xl border border-slate-200 bg-slate-50 text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:bg-white transition text-sm"/>
          </div>
        </div>

        <div>
          <label class="block text-sm font-semibold text-slate-700 mb-2">รหัสผ่าน</label>
          <div class="relative">
            <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
            </svg>
            <input id="inp-password" type="password" placeholder="รหัสผ่าน"
              class="w-full pl-10 pr-4 py-3 rounded-xl border border-slate-200 bg-slate-50 text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:bg-white transition text-sm"/>
          </div>
        </div>

        <div>
          <label class="block text-sm font-semibold text-slate-700 mb-2">รหัสวิชา (courseid)</label>
          <div class="relative">
            <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
            </svg>
            <input id="inp-courseid" type="number" placeholder="เช่น 4832"
              class="w-full pl-10 pr-4 py-3 rounded-xl border border-slate-200 bg-slate-50 text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:bg-white transition text-sm"/>
          </div>
        </div>

        <div id="login-error" class="hidden text-sm text-red-600 bg-red-50 border border-red-200 rounded-xl px-4 py-3"></div>

        <button onclick="doLogin()"
          class="w-full py-3.5 bg-indigo-600 hover:bg-indigo-700 active:scale-[0.98] text-white font-semibold rounded-xl transition-all duration-150 flex items-center justify-center gap-2 shadow-sm shadow-indigo-200 text-sm">
          <span id="login-btn-text">เข้าสู่ระบบ</span>
          <svg id="login-spinner" class="hidden w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4l3-3-3-3V4a10 10 0 100 20v-4l-3 3 3 3v-4a8 8 0 01-8-8z"/>
          </svg>
        </button>

      </div>
    </div>

    <p class="text-center text-xs text-slate-400 mt-6">ข้อมูลใช้เพื่อดึงเนื้อหาผ่าน API เท่านั้น</p>
  </div>
</div>

<!-- ======= MAIN PAGE ======= -->
<div id="page-main" class="hidden min-h-screen">

  <!-- Top Nav -->
  <nav class="bg-white border-b border-slate-100 sticky top-0 z-50 shadow-sm">
    <div class="max-w-5xl mx-auto px-4 h-14 flex items-center justify-between">
      <div class="flex items-center gap-3">
        <div class="w-8 h-8 rounded-xl bg-indigo-600 flex items-center justify-center">
          <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
          </svg>
        </div>
        <span class="font-bold text-slate-800 text-sm">E-Learning Viewer</span>
      </div>
      <div class="flex items-center gap-3">
        <span id="nav-student" class="text-xs text-slate-500 hidden sm:block"></span>
        <button onclick="doLogout()" class="text-xs text-slate-500 hover:text-red-500 transition flex items-center gap-1">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
          </svg>
          ออกจากระบบ
        </button>
      </div>
    </div>
  </nav>

  <!-- Tab bar -->
  <div class="bg-white border-b border-slate-100">
    <div class="max-w-5xl mx-auto px-4 flex gap-1">
      <button onclick="switchTab('quiz')" id="tab-quiz"
        class="tab-btn px-5 py-3.5 text-sm font-semibold text-indigo-600 border-b-2 border-indigo-600 transition-all flex items-center gap-2">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
        </svg>
        Quiz
      </button>
      <button onclick="switchTab('video')" id="tab-video"
        class="tab-btn px-5 py-3.5 text-sm font-semibold text-slate-400 border-b-2 border-transparent transition-all flex items-center gap-2">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        Video
      </button>
      <button onclick="switchTab('automark')" id="tab-automark"
        class="tab-btn px-5 py-3.5 text-sm font-semibold text-slate-400 border-b-2 border-transparent transition-all flex items-center gap-2">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
        </svg>
        Auto Mark
      </button>
    </div>
  </div>

  <div class="max-w-5xl mx-auto px-4 py-6">

    <!-- QUIZ TAB -->
    <div id="tab-content-quiz" class="fade-in">
      <div id="quiz-list-view">
        <div id="quiz-list-content">
          <div class="flex items-center justify-center gap-3 py-16 text-slate-400">
            <svg class="w-5 h-5 animate-spin text-indigo-400" fill="none" viewBox="0 0 24 24">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
              <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4l3-3-3-3V4a10 10 0 100 20v-4l-3 3 3 3v-4a8 8 0 01-8-8z"/>
            </svg>
            <span class="text-sm">กำลังโหลด...</span>
          </div>
        </div>
      </div>
      <div id="quiz-detail-view" class="hidden"></div>
    </div>

    <!-- VIDEO TAB -->
    <div id="tab-content-video" class="hidden fade-in">

      <!-- Payload import banner -->
      <!-- Template panel -->
      <div id="template-panel" class="bg-white border border-slate-200 rounded-2xl p-4 mb-4">
        <div class="flex items-center justify-between mb-3">
          <div>
            <p class="text-sm font-bold text-slate-800">ตั้งค่า Template วิดีโอ</p>
            <p class="text-xs text-slate-500 mt-0.5">กรอกข้อมูลจาก Network tab (setLearnProgress payload) บทใดก็ได้ 1 บท</p>
          </div>
          <button onclick="toggleTemplatePanel()" id="template-toggle-btn"
            class="text-xs text-slate-400 hover:text-slate-600 border border-slate-200 px-3 py-1.5 rounded-xl transition-colors">
            ซ่อน
          </button>
        </div>

        <div id="template-form">
          <!-- Paste JSON row -->
          <div class="bg-indigo-50 border border-indigo-200 rounded-xl p-3 mb-3">
            <p class="text-xs font-semibold text-indigo-700 mb-2">📋 วาง Payload JSON (แนะนำ)</p>
            <div class="flex gap-2">
              <textarea id="payload-input" rows="2"
                placeholder='{"recid":1784457,"openid":50656911100,"itemid":641473,"lessonid":4107685,"full_time":368,...}'
                class="flex-1 px-3 py-2 rounded-xl border border-indigo-200 bg-white text-xs text-slate-700 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-400 resize-none font-mono"></textarea>
              <button onclick="importPayload()"
                class="px-3 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-xl transition-all self-start">
                Import
              </button>
            </div>
          </div>

          <!-- Manual fields -->
          <div class="grid grid-cols-2 gap-2 mb-3">
            <div>
              <label class="block text-xs font-medium text-slate-600 mb-1">openid *</label>
              <input id="tpl-openid" type="number" placeholder="50656911100"
                class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 text-xs focus:outline-none focus:ring-2 focus:ring-indigo-400"/>
            </div>
            <div>
              <label class="block text-xs font-medium text-slate-600 mb-1">lessonid *</label>
              <input id="tpl-lessonid" type="number" placeholder="4107685"
                class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 text-xs focus:outline-none focus:ring-2 focus:ring-indigo-400"/>
            </div>
            <div>
              <label class="block text-xs font-medium text-slate-600 mb-1">full_time (วินาที) *</label>
              <input id="tpl-fulltime" type="number" placeholder="368"
                class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 text-xs focus:outline-none focus:ring-2 focus:ring-indigo-400"/>
            </div>
            <div>
              <label class="block text-xs font-medium text-slate-600 mb-1">item_type</label>
              <input id="tpl-itemtype" type="text" value="M"
                class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 text-xs focus:outline-none focus:ring-2 focus:ring-indigo-400"/>
            </div>
          </div>

          <div class="flex gap-2">
            <button onclick="applyTemplateToAll()"
              class="flex-1 py-2.5 bg-emerald-600 hover:bg-emerald-700 active:scale-[0.98] text-white text-xs font-semibold rounded-xl transition-all flex items-center justify-center gap-1.5">
              <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
              </svg>
              Mark ทุกวิดีโอด้วย Template นี้
            </button>
            <span id="payload-msg" class="text-xs self-center text-emerald-700 font-medium hidden"></span>
          </div>
        </div>
      </div>

      <div id="video-content">
        <div class="flex items-center justify-center gap-3 py-16 text-slate-400">
          <svg class="w-5 h-5 animate-spin text-indigo-400" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4l3-3-3-3V4a10 10 0 100 20v-4l-3 3 3 3v-4a8 8 0 01-8-8z"/>
          </svg>
          <span class="text-sm">กำลังโหลด...</span>
        </div>
      </div>
    </div>

    <!-- AUTO MARK TAB -->
    <div id="tab-content-automark" class="hidden fade-in">
      <div id="automark-content">
        <div class="bg-indigo-50 border border-indigo-200 rounded-2xl px-5 py-4 mb-5">
          <p class="font-semibold text-indigo-800 text-sm mb-1">⚡ Auto Mark Mode</p>
          <p class="text-xs text-indigo-700 leading-relaxed">
            ดึง itemid ทุกบทจาก API แล้วยิง setLearnProgress ให้ครบ 100% อัตโนมัติ<br>
            ต้องกรอก <strong>lessonid</strong>, <strong>openid</strong>, <strong>full_time</strong> จากบทที่เคยดูจริงสักบทนึง
          </p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-100 p-5 space-y-4 mb-4">
          <h3 class="font-semibold text-slate-800 text-sm">ค่าคงที่ (จาก Network tab บทใดก็ได้)</h3>
          <div class="grid grid-cols-2 gap-3">
            <div>
              <label class="block text-xs font-medium text-slate-600 mb-1">lessonid *</label>
              <input id="am-lessonid" type="number" placeholder="4107597"
                class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400"/>
            </div>
            <div>
              <label class="block text-xs font-medium text-slate-600 mb-1">openid *</label>
              <input id="am-openid" type="number" placeholder="50656911100"
                class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400"/>
            </div>
            <div>
              <label class="block text-xs font-medium text-slate-600 mb-1">full_time (วินาที) *</label>
              <input id="am-fulltime" type="number" placeholder="383"
                class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400"/>
            </div>
            <div>
              <label class="block text-xs font-medium text-slate-600 mb-1">item_type</label>
              <input id="am-itemtype" type="text" value="M"
                class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400"/>
            </div>
          </div>

          <button onclick="startAutoMark()"
            class="w-full py-3 bg-indigo-600 hover:bg-indigo-700 active:scale-[0.98] text-white font-semibold rounded-xl text-sm transition-all flex items-center justify-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
            </svg>
            <span id="am-btn-text">เริ่ม Auto Mark ทุกบท</span>
          </button>
        </div>

        <div id="am-progress" class="hidden bg-white rounded-2xl border border-slate-100 p-5">
          <div class="flex items-center justify-between mb-3">
            <h3 class="font-semibold text-slate-800 text-sm">ผลการ Mark</h3>
            <span id="am-summary" class="text-xs text-slate-500"></span>
          </div>
          <div id="am-log" class="space-y-2"></div>
        </div>
      </div>
    </div>

  </div>
</div>

<script>
// ── State ──────────────────────────────────────────────────────
const state = { token: "", recid: "", studentId: "", courseid: "" };

// ── Login ──────────────────────────────────────────────────────
async function doLogin() {
  const studentId = document.getElementById("inp-student").value.trim();
  const password  = document.getElementById("inp-password").value.trim();
  const courseid  = document.getElementById("inp-courseid").value.trim();

  if (!studentId || !password || !courseid) {
    showLoginError("กรุณากรอกข้อมูลให้ครบทุกช่อง");
    return;
  }

  setLoginLoading(true);
  hideLoginError();

  try {
    const params = new URLSearchParams({ username: studentId, password, app_type: "brownser" });

    // ── Step 1: fetch ──
    let res, rawText;
    try {
      res = await fetch(`https://e-ed.e-tech.ac.th/api/login?${params}`, {
        method: "POST",
        headers: { "Accept": "application/json" }
      });
      rawText = await res.text();
      console.log("login raw:", rawText.substring(0, 500));
    } catch (fetchErr) {
      showLoginError(
        "⚠️ ไม่สามารถเชื่อมต่อได้ — CORS block\n" +
        "วิธีแก้: ติดตั้ง Chrome extension 'CORS Unblock' แล้วกดเปิดใช้งาน (icon เปลี่ยนเป็นสีส้ม)"
      );
      return;
    }

    // ── Step 2: parse JSON ──
    let data;
    try {
      data = JSON.parse(rawText);
    } catch {
      if (rawText.trim().startsWith("<")) {
        showLoginError(
          "⚠️ เซิร์ฟเวอร์ตอบกลับ HTML แทน JSON — CORS ถูกบล็อก\n" +
          "วิธีแก้: ติดตั้ง 'CORS Unblock' extension แล้วเปิดใช้งาน"
        );
      } else {
        showLoginError("ตอบกลับผิดรูปแบบ: " + rawText.substring(0, 80));
      }
      return;
    }

    console.log("login parsed:", data);

    // ── Step 3: extract token ──
    const token = data.token || data.access_token || data.data?.token || data.result?.token || "";
    const recid = String(data.recid || data.user?.recid || data.data?.recid || data.result?.recid || "");

    if (!token) {
      showLoginError(data.message || data.error || data.msg || "ไม่พบ token — รหัสนักศึกษาหรือรหัสผ่านอาจไม่ถูกต้อง");
      return;
    }

    state.token     = token;
    state.recid     = recid;
    state.studentId = studentId;
    state.courseid  = courseid;

    document.getElementById("nav-student").textContent = `รหัส: ${studentId}`;
    showMainPage();
    loadAll();

  } catch (e) {
    showLoginError("เกิดข้อผิดพลาด: " + e.message);
  } finally {
    setLoginLoading(false);
  }
}

function setLoginLoading(on) {
  document.getElementById("login-btn-text").textContent = on ? "กำลังเข้าสู่ระบบ..." : "เข้าสู่ระบบ";
  document.getElementById("login-spinner").classList.toggle("hidden", !on);
}
function showLoginError(msg) {
  const el = document.getElementById("login-error");
  el.style.whiteSpace = "pre-line";
  el.textContent = msg;
  el.classList.remove("hidden");
}
function hideLoginError() { document.getElementById("login-error").classList.add("hidden"); }

function showMainPage() {
  document.getElementById("page-login").classList.add("hidden");
  document.getElementById("page-main").classList.remove("hidden");
}
function doLogout() {
  Object.assign(state, { token:"", recid:"", studentId:"", courseid:"" });
  document.getElementById("page-main").classList.add("hidden");
  document.getElementById("page-login").classList.remove("hidden");
}

// ── Tab ────────────────────────────────────────────────────────
function switchTab(tab) {
  ["quiz","video","automark"].forEach(t => {
    const active = t === tab;
    document.getElementById(`tab-content-${t}`).classList.toggle("hidden", !active);
    const btn = document.getElementById(`tab-${t}`);
    btn.className = active
      ? "tab-btn px-5 py-3.5 text-sm font-semibold text-indigo-600 border-b-2 border-indigo-600 transition-all flex items-center gap-2"
      : "tab-btn px-5 py-3.5 text-sm font-semibold text-slate-400 border-b-2 border-transparent transition-all flex items-center gap-2";
  });
}

// ── Load all ───────────────────────────────────────────────────
async function loadAll() {
  // เรียก progress-score ครั้งเดียว แล้ว share ให้ทั้ง Quiz และ Video
  const { token, recid, courseid } = state;
  let progressData = null;
  try {
    const res = await fetch(
      `https://e-ed.e-tech.ac.th/api/me/progress-score/${courseid}?recid=${recid}&token=${token}`
    );
    progressData = await res.json();
    // เก็บลง progressCache
    progressData.forEach(unit => {
      (unit.childs || []).forEach(child => { progressCache[child.itemid] = child; });
    });
  } catch(e) {
    console.warn("progress-score fetch error:", e.message);
  }

  await Promise.all([
    loadQuizList(progressData),
    loadVideoList(progressData)
  ]);
}

// ── Progress / items list ──────────────────────────────────────
async function loadQuizList(progressData) {
  try {
    const data = progressData || [];
    renderQuizList(data);
  } catch(e) {
    document.getElementById("quiz-list-content").innerHTML = errHTML("โหลด Quiz ไม่สำเร็จ");
  }
}

function renderQuizList(data) {
  let html = "";
  data.forEach(unit => {
    const quizItems = unit.childs.filter(c => c.item_type === "Q" || c.lesson_type === "Y");
    if (!quizItems.length) return;
    html += `<h2 class="text-sm font-semibold text-slate-500 uppercase tracking-wider mb-3 mt-6 first:mt-0">${unit.title}</h2><div class="space-y-3">`;
    quizItems.forEach(child => {
      const score   = child.stu_score ?? null;
      const max     = child.item_score;
      const pct     = score !== null ? Math.round((score/max)*100) : null;
      const barCol  = pct===null?"bg-slate-200":pct>=80?"bg-emerald-500":pct>=50?"bg-amber-400":"bg-red-400";
      const txtCol  = pct===null?"text-slate-400":pct>=80?"text-emerald-600":pct>=50?"text-amber-600":"text-red-500";
      html += `
        <div class="bg-white rounded-2xl border border-slate-100 px-5 py-4 card-hover cursor-pointer" onclick="openQuiz(${child.itemid})">
          <div class="flex items-start justify-between gap-3">
            <div class="flex-1 min-w-0">
              <p class="font-medium text-slate-800 text-sm leading-snug truncate">${child.title}</p>
              <span class="text-xs text-slate-400">itemid: ${child.itemid}</span>
            </div>
            <div class="text-right flex-shrink-0">
              <span class="text-lg font-bold ${txtCol}">${score!==null?score:"–"}</span>
              <span class="text-xs text-slate-400"> / ${max}</span>
            </div>
          </div>
          <div class="mt-3 h-1 bg-slate-100 rounded-full overflow-hidden">
            <div class="${barCol} h-full rounded-full" style="width:${pct??0}%"></div>
          </div>
          <div class="mt-2 flex items-center gap-1 text-indigo-500 text-xs font-medium">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
            ดูคำถามและเฉลย
          </div>
        </div>`;
    });
    html += `</div>`;
  });
  document.getElementById("quiz-list-content").innerHTML = html || `<p class="text-slate-400 text-sm text-center py-10">ไม่พบรายการ Quiz</p>`;
}

// ── Quiz detail ────────────────────────────────────────────────
async function openQuiz(itemid) {
  document.getElementById("quiz-list-view").classList.add("hidden");
  const detail = document.getElementById("quiz-detail-view");
  detail.classList.remove("hidden");
  detail.innerHTML = spinnerHTML("กำลังโหลด Quiz...");

  const { token } = state;
  try {
    const res  = await fetch(`https://e-ed.e-tech.ac.th/api/quiz/${itemid}/answer?token=${token}`);
    const data = await res.json();
    renderQuizDetail(itemid, data);
  } catch(e) {
    detail.innerHTML = errHTML("โหลด Quiz ไม่สำเร็จ");
  }
}

function renderQuizDetail(itemid, data) {
  let html = `
    <button onclick="backToList()" class="flex items-center gap-2 text-indigo-500 hover:text-indigo-700 font-medium text-sm mb-5 transition-colors">
      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
      </svg>
      กลับ
    </button>
    <div class="flex items-center gap-3 mb-5">
      <span class="text-xs bg-indigo-100 text-indigo-700 font-semibold px-3 py-1 rounded-full">itemid: ${itemid}</span>
      <span class="text-xs text-slate-500">${data.length} ข้อ</span>
    </div>
    <div class="space-y-4">`;

  data.forEach((quiz, i) => {
    const correct = quiz.choices_show_answer?.find(c => c.answer === "Y");
    html += `
      <div class="bg-white rounded-2xl border border-slate-100 overflow-hidden fade-in" style="animation-delay:${i*40}ms">
        <div class="flex items-center gap-3 px-5 py-2.5 bg-slate-50 border-b border-slate-100">
          <span class="w-6 h-6 rounded-full bg-indigo-600 text-white text-xs font-bold flex items-center justify-center flex-shrink-0">${i+1}</span>
          <span class="text-xs text-slate-500 font-medium">คำถาม</span>
        </div>
        <div class="px-5 py-4">
          <p class="text-slate-800 text-sm leading-relaxed">${cleanText(quiz.question)}</p>
          ${quiz.choices_show_answer?.length ? `
          <div class="mt-3 space-y-2">
            ${quiz.choices_show_answer.map(c => `
              <div class="flex items-start gap-2 px-3 py-2 rounded-xl text-sm ${c.answer==="Y"?"bg-emerald-50 border border-emerald-200":"bg-slate-50 border border-slate-100"}">
                <span class="${c.answer==="Y"?"text-emerald-500":"text-slate-300"} mt-0.5 flex-shrink-0">
                  ${c.answer==="Y"
                    ? `<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>`
                    : `<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9" stroke-width="1.5"/></svg>`}
                </span>
                <span class="${c.answer==="Y"?"text-emerald-800 font-medium":"text-slate-600"}">${cleanText(c.choice_text)}</span>
              </div>`).join("")}
          </div>` : ""}
        </div>
      </div>`;
  });

  html += `</div>`;
  document.getElementById("quiz-detail-view").innerHTML = html;
}

function backToList() {
  document.getElementById("quiz-detail-view").classList.add("hidden");
  document.getElementById("quiz-list-view").classList.remove("hidden");
}

// ── Video — state ──────────────────────────────────────────────
const videoCache    = {};  // { [itemid]: lesson object }
const progressCache = {};  // { [itemid]: child from progress-score }
let unitTopics      = [];  // units จาก progress-score (parent itemid)

// ── Video list — โหลด unit topics แล้วดึง lessons ของแต่ละ unit ──
async function loadVideoList(progressData) {
  const { token, recid, courseid } = state;
  const vc = document.getElementById("video-content");

  vc.innerHTML = spinnerHTML("กำลังโหลดรายการวิดีโอ...");

  try {
    // Step 1: ดึง unit list จาก v2Items
    const res = await fetch(
      `https://e-ed.e-tech.ac.th/api/course/${courseid}/v2Items?recid=${recid}&token=${token}`
    );
    const units = await res.json();
    console.log("v2Items:", units);

    // Step 2: flatten child video items (lesson_type=Y)
    const videoItems = [];
    units.forEach(unit => {
      (unit.child || []).forEach(child => {
        if (child.lesson_type === "Y") {
          videoItems.push({ unitTitle: unit.title, ...child });
        }
      });
    });

    if (videoItems.length === 0) {
      vc.innerHTML = `<div class="text-center py-12 text-slate-400 text-sm">ไม่พบรายการวิดีโอ</div>`;
      return;
    }

    // Step 3: render cards ก่อน
    renderVideoCards(videoItems);

    // Step 4: progressCache ถูกเติมแล้วจาก loadAll → patch cards ได้เลย
    videoItems.forEach(v => patchCard(v.itemid));

  } catch (e) {
    vc.innerHTML = errHTML("โหลด Video ไม่สำเร็จ: " + e.message);
  }
}

// ── fetchProgressAndPatchCards (legacy, unused) ────────────────
async function fetchProgressAndPatchCards() {
  const { token, recid, courseid } = state;
  try {
    const res  = await fetch(
      `https://e-ed.e-tech.ac.th/api/me/progress-score/${courseid}?recid=${recid}&token=${token}`
    );
    const data = await res.json();
    console.log("progress-score for video patch:", data);

    // flatten ทุก child จากทุก unit เข้า progressCache
    data.forEach(unit => {
      (unit.childs || []).forEach(child => {
        progressCache[child.itemid] = child;
      });
    });

    // patch แต่ละ card ที่แสดงอยู่
    Object.keys(progressCache).forEach(id => patchCard(Number(id)));

  } catch(e) {
    console.warn("fetchProgressAndPatchCards error:", e.message);
  }
}

// ── Import payload จาก Network tab ────────────────────────────
function toggleTemplatePanel() {
  const form = document.getElementById("template-form");
  const btn  = document.getElementById("template-toggle-btn");
  const hidden = form.classList.toggle("hidden");
  btn.textContent = hidden ? "แสดง" : "ซ่อน";
}

function importPayload() {
  const raw = document.getElementById("payload-input").value.trim();
  if (!raw) return;

  let payloads = [];
  try {
    const parsed = JSON.parse(raw);
    payloads = Array.isArray(parsed) ? parsed : [parsed];
  } catch {
    // ลอง extract JSON objects จากข้อความ
    const stack = [];
    let start = -1;
    for (let i = 0; i < raw.length; i++) {
      if (raw[i] === '{') { if (stack.length === 0) start = i; stack.push('{'); }
      else if (raw[i] === '}') {
        stack.pop();
        if (stack.length === 0 && start >= 0) {
          try { payloads.push(JSON.parse(raw.slice(start, i+1))); } catch {}
          start = -1;
        }
      }
    }
  }

  if (payloads.length === 0) {
    showPayloadMsg("❌ ไม่สามารถ parse JSON ได้", "red"); return;
  }

  // ใช้ค่าจาก payload แรกเป็น template และเติม fields
  const first = payloads[0];
  if (first.openid)   document.getElementById("tpl-openid").value   = first.openid;
  if (first.lessonid) document.getElementById("tpl-lessonid").value = first.lessonid;
  if (first.full_time)document.getElementById("tpl-fulltime").value = first.full_time;
  if (first.item_type)document.getElementById("tpl-itemtype").value = first.item_type;

  // patch card ที่ตรงกับ itemid ใน payload
  let patched = 0;
  payloads.forEach(p => {
    if (!p.itemid) return;
    progressCache[p.itemid] = { ...(progressCache[p.itemid] || {}), ...p };
    videoCache[p.itemid]    = { ...(videoCache[p.itemid]    || {}), ...p };
    patchCard(p.itemid);
    patched++;
  });

  showPayloadMsg(`✓ Import สำเร็จ — อัปเดต ${patched} card และตั้ง template แล้ว`, "emerald");
}

// Mark ทุก video card โดยใช้ template (openid/lessonid/full_time เดียวกัน เปลี่ยนแค่ itemid)
async function applyTemplateToAll() {
  const openid   = Number(document.getElementById("tpl-openid").value)   || 0;
  const lessonid = Number(document.getElementById("tpl-lessonid").value) || 0;
  const fullTime = Number(document.getElementById("tpl-fulltime").value) || 0;
  const itemType = document.getElementById("tpl-itemtype").value.trim()  || "M";

  if (!openid || !lessonid || !fullTime) {
    showPayloadMsg("❌ กรุณากรอก openid, lessonid, full_time ให้ครบ", "red"); return;
  }

  // รวบรวม itemids ทุก video card ที่ยังไม่ done
  const buttons = document.querySelectorAll("[id^='btn-vc-']");
  const targets = [];
  buttons.forEach(btn => {
    if (btn.classList.contains("cursor-default")) return; // already done
    const itemid = Number(btn.id.replace("btn-vc-",""));
    if (itemid) targets.push(itemid);
  });

  if (targets.length === 0) {
    showPayloadMsg("✓ ทุกวิดีโอ Mark ครบแล้ว!", "emerald"); return;
  }

  showPayloadMsg(`⏳ กำลัง Mark ${targets.length} วิดีโอ...`, "slate");
  const { token, recid, studentId, courseid } = state;
  let success = 0, fail = 0;

  for (const itemid of targets) {
    const body = {
      recid:       Number(recid) || 0,
      openid,
      student_id:  studentId,
      itemid,
      lessonid,
      lesson_type: "Y",
      item_type:   itemType,
      courseid:    Number(courseid),
      full_time:   fullTime,
      view_time:   fullTime,
      percent:     100
    };
    try {
      const res = await fetch(
        `https://e-ed.e-tech.ac.th/api/setLearnProgress?token=${token}`,
        { method:"POST", headers:{"Content-Type":"application/json"}, body: JSON.stringify(body) }
      );
      if (res.ok) {
        success++;
        // อัปเดต UI
        progressCache[itemid] = { ...(progressCache[itemid]||{}), ...body, view_success:"Y", percent:100 };
        patchCard(itemid);
      } else { fail++; }
    } catch { fail++; }
    // หน่วงเล็กน้อยเพื่อไม่ flood server
    await new Promise(r => setTimeout(r, 300));
  }

  showPayloadMsg(`✓ Mark สำเร็จ ${success} รายการ${fail>0?" | ❌ ล้มเหลว "+fail+" รายการ":""}`, success>0?"emerald":"red");
}

function showPayloadMsg(msg, color) {
  const el = document.getElementById("payload-msg");
  if (!el) return;
  const cls = color === "emerald"
    ? "text-emerald-700" : color === "red"
    ? "text-red-600" : "text-slate-500";
  el.className = `text-xs self-center font-medium ${cls}`;
  el.textContent = msg;
  el.classList.remove("hidden");
  if (color === "emerald") setTimeout(() => el.classList.add("hidden"), 4000);
}

function patchCard(itemid) {
  const child = progressCache[itemid];
  if (!child) return;

  const ft       = child.full_time  || 0;
  const lessonid = child.lessonid   || child.itemid || 0;
  const openid   = child.openid     || 0;
  const itemType = child.item_type  || "M";
  const isDone   = child.view_success === "Y" || (child.percent >= 100);

  // เก็บลง videoCache ด้วย
  if (!videoCache[itemid]) videoCache[itemid] = {};
  Object.assign(videoCache[itemid], child);

  // full_time label
  const ftEl = document.getElementById(`ft-${itemid}`);
  if (ftEl) ftEl.textContent = ft ? fmtTime(ft) + " (" + ft + "s)" : "-";

  // lessonid label
  const lidEl = document.getElementById(`lid-${itemid}`);
  if (lidEl) lidEl.textContent = "lessonid: " + (lessonid || "-");

  // ปุ่ม
  const btn = document.getElementById(`btn-vc-${itemid}`);
  if (!btn) return;

  if (isDone) {
    btn.textContent = "✓ ดูครบแล้ว";
    btn.className = "mt-3 w-full py-2.5 rounded-xl text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200 cursor-default";
    btn.disabled = false;
    // อัปเดต card border
    const card = document.getElementById(`card-${itemid}`);
    if (card) card.classList.replace("border-slate-100", "border-emerald-200");
    const bar = document.getElementById(`bar-${itemid}`);
    if (bar) { bar.classList.replace("bg-indigo-400", "bg-emerald-500"); bar.style.width = "100%"; }
    const statusEl = document.getElementById(`status-${itemid}`);
    if (statusEl) statusEl.textContent = "สถานะ: ✓ ดูแล้ว";
  } else if (ft > 0) {
    // มีข้อมูลครบ → เปิดใช้ปุ่ม
    btn.setAttribute("onclick",
      `markVideoCard(${itemid}, ${ft}, ${lessonid}, ${openid}, '${itemType}')`
    );
    btn.textContent = `▶ Mark ครบ (${fmtTime(ft)})`;
    btn.className = "mt-3 w-full py-2.5 rounded-xl text-xs font-semibold transition-all bg-indigo-600 hover:bg-indigo-700 active:scale-[0.98] text-white shadow-sm";
    btn.disabled = false;
  } else {
    // ไม่มี full_time → ให้กรอก manual
    btn.textContent = "⚠ ไม่พบ full_time";
    btn.className = "mt-3 w-full py-2.5 rounded-xl text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200 cursor-default";
    btn.disabled = false;
  }
}

async function fetchTopicLessons(unitItemid, unitTitle, token, courseid) {
  // ลอง endpoints หลาย pattern
  const endpoints = [
    `https://e-ed.e-tech.ac.th/api/subject/${courseid}/topic/${unitItemid}/lessons?token=${token}`,
    `https://e-ed.e-tech.ac.th/api/topic/${unitItemid}/lessons?token=${token}`,
    `https://e-ed.e-tech.ac.th/api/lesson-items/${unitItemid}?token=${token}`,
    `https://e-ed.e-tech.ac.th/api/course/${courseid}/topic/${unitItemid}?token=${token}`,
  ];

  for (const url of endpoints) {
    try {
      const res  = await fetch(url);
      const text = await res.text();
      if (!text.trim().startsWith("[") && !text.trim().startsWith("{")) continue;
      const data = JSON.parse(text);
      const lessons = Array.isArray(data) ? data : (data.lessons || data.items || data.data || []);
      if (lessons.length > 0) {
        console.log(`✓ unit ${unitItemid} → ${url.split("/api/")[1].split("?")[0]} (${lessons.length} items)`);
        lessons.forEach(l => { videoCache[l.itemid || l.id] = { ...l, _unitTitle: unitTitle }; });
        return { unitTitle, lessons };
      }
    } catch { /* ลอง endpoint ถัดไป */ }
  }

  console.warn(`✗ ไม่พบ lessons สำหรับ unit ${unitItemid} (${unitTitle})`);
  return null;
}

function renderVideoSections(sections) {
  const vc = document.getElementById("video-content");

  if (!sections.length) {
    // ไม่พบผ่าน API อัตโนมัติ → แสดง Manual Mark mode
    renderManualMode();
    return;
  }

  let html = `
    <div class="flex items-center justify-between mb-5">
      <p class="text-sm text-slate-500">${sections.reduce((s,sec) => s + sec.lessons.length, 0)} รายการ</p>
      <button onclick="renderManualMode()"
        class="text-xs text-indigo-500 hover:text-indigo-700 border border-indigo-200 px-3 py-1.5 rounded-xl transition-colors">
        + Mark แบบ Manual
      </button>
    </div>`;

  sections.forEach(({ unitTitle, lessons }) => {
    const videoLessons = lessons.filter(l =>
      l.item_type === "M" || l.item_type === "V" || l.type === "video" ||
      (l.title && /วิด|video|clip|mp4/i.test(l.title))
    );
    if (!videoLessons.length) return;

    html += `<h2 class="text-sm font-semibold text-slate-500 uppercase tracking-wider mb-3 mt-6 first:mt-0">${unitTitle}</h2>
             <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">`;

    videoLessons.forEach(lesson => {
      const itemid = lesson.itemid || lesson.id;
      const pct    = lesson.percent ?? 0;
      const isDone = pct >= 100;
      html += videoCardHTML(itemid, lesson.title || `Lesson ${itemid}`, lesson.full_time || 0, pct, isDone);
    });

    html += `</div>`;
  });

  vc.innerHTML = html;
}

// ── Video Cards ──────────────────────────────────────────────────
function renderVideoCards(videoItems) {
  const vc = document.getElementById("video-content");

  let html = `
    <div class="mb-5 flex items-center justify-between">
      <div>
        <h2 class="text-lg font-bold text-slate-800">รายการวิดีโอ</h2>
        <p class="text-sm text-slate-500">พบทั้งหมด ${videoItems.length} รายการ — กำลังโหลดรายละเอียด...</p>
      </div>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
  `;

  videoItems.forEach(video => {
    const isDone      = video.view_success === "Y";
    const canViewText = video.can_view === "Y" ? "เปิดดูได้" : "ยังเปิดดูไม่ได้";
    const canViewClass = video.can_view === "Y"
      ? "bg-emerald-50 text-emerald-600"
      : "bg-red-50 text-red-500";
    const percent = isDone ? 100 : 0;

    html += `
      <div class="bg-white rounded-2xl border ${isDone ? "border-emerald-200" : "border-slate-100"} p-5 card-hover" id="card-${video.itemid}">
        <div class="flex items-start justify-between gap-3">
          <div class="flex-1">
            <p class="text-xs text-slate-400 mb-1">${video.unitTitle || ""}</p>
            <h3 class="font-semibold text-slate-800 text-sm leading-relaxed">${video.title || "Video"}</h3>
            <div class="mt-2 space-y-0.5 text-xs text-slate-400">
              <p>itemid: ${video.itemid}</p>
              <p id="lid-${video.itemid}">lessonid: <span class="animate-pulse">กำลังโหลด...</span></p>
              <p>full_time: <span id="ft-${video.itemid}" class="animate-pulse">กำลังโหลด...</span></p>
            </div>
          </div>
          <span class="text-xs px-2 py-1 rounded-full ${canViewClass} font-semibold flex-shrink-0">${canViewText}</span>
        </div>

        <div class="mt-4 h-2 bg-slate-100 rounded-full overflow-hidden">
          <div id="bar-${video.itemid}" class="h-full ${isDone ? "bg-emerald-500" : "bg-indigo-400"} rounded-full transition-all" style="width:${percent}%"></div>
        </div>
        <p id="status-${video.itemid}" class="mt-1.5 text-xs text-slate-400">สถานะ: ${isDone ? "✓ ดูแล้ว" : "ยังไม่สำเร็จ"}</p>

        <button id="btn-vc-${video.itemid}"
          onclick="markVideoCard(${video.itemid}, 0, 0, 0, '${video.item_type || "M"}')"
          ${isDone ? "disabled" : ""}
          class="mt-3 w-full py-2.5 rounded-xl text-xs font-semibold transition-all ${isDone
            ? "bg-emerald-50 text-emerald-700 border border-emerald-200 cursor-default"
            : "bg-slate-200 text-slate-500 cursor-wait"}">
          ${isDone ? "✓ ดูครบแล้ว" : "⏳ กำลังโหลดข้อมูล..."}
        </button>
      </div>
    `;
  });

  html += `</div>`;
  vc.innerHTML = html;
}
async function markVideoCard(itemid, fullTime, lessonid, openid, itemType) {
  const btn = document.getElementById(`btn-vc-${itemid}`);
  if (!btn || btn.disabled) return;

  // ถ้า fullTime ยังเป็น 0 แสดงว่าข้อมูลยังโหลดไม่เสร็จ
  if (fullTime === 0) {
    showToast("⏳ ข้อมูลยังโหลดไม่เสร็จ กรุณารอสักครู่", "red");
    return;
  }

  btn.textContent = "⏳ กำลังส่ง...";
  btn.disabled = true;

  const { token, recid, studentId, courseid } = state;
  const body = {
    recid:       Number(recid) || 0,
    openid:      openid || 0,
    student_id:  studentId,
    itemid:      itemid,
    lessonid:    lessonid || itemid,
    lesson_type: "Y",
    item_type:   itemType || "M",
    courseid:    Number(courseid),
    full_time:   fullTime,
    view_time:   fullTime,
    percent:     100
  };

  console.log("markVideoCard body:", body);

  try {
    const res = await fetch(`https://e-ed.e-tech.ac.th/api/setLearnProgress?token=${token}`, {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify(body)
    });
    const text = await res.text();
    console.log("markVideoCard response:", text);

    if (res.ok) {
      // อัปเดต UI ให้เป็น "ครบแล้ว"
      btn.textContent = "✓ ดูครบแล้ว";
      btn.className = "mt-3 w-full py-2.5 rounded-xl text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200 cursor-default";
      btn.disabled = false;

      const card = document.getElementById(`card-${itemid}`);
      if (card) card.classList.replace("border-slate-100", "border-emerald-200");

      const bar = document.getElementById(`bar-${itemid}`);
      if (bar) { bar.classList.replace("bg-indigo-400", "bg-emerald-500"); bar.style.width = "100%"; }

      const statusEl = document.getElementById(`status-${itemid}`);
      if (statusEl) statusEl.textContent = "สถานะ: ✓ ดูแล้ว";

      showToast(`✓ Mark ครบแล้ว! (itemid: ${itemid})`, "emerald");
    } else {
      let result = {}; try { result = JSON.parse(text); } catch {}
      btn.textContent = `▶ Mark ครบ (${fmtTime(fullTime)})`;
      btn.disabled = false;
      showToast("ไม่สำเร็จ: " + (result.message || result.error || res.status), "red");
    }
  } catch(e) {
    btn.textContent = `▶ Mark ครบ (${fmtTime(fullTime)})`;
    btn.disabled = false;
    showToast("Error: " + e.message, "red");
  }
}

async function manualMark() {
  const itemid   = Number(document.getElementById("m-itemid").value);
  const lessonid = Number(document.getElementById("m-lessonid").value);
  const openid   = Number(document.getElementById("m-openid").value);
  const fullTime = Number(document.getElementById("m-fulltime").value);
  const recid    = Number(document.getElementById("m-recid").value) || Number(state.recid);
  const itemType = document.getElementById("m-itemtype").value.trim() || "M";

  if (!itemid || !lessonid || !fullTime) {
    showManualMsg("กรุณากรอก itemid, lessonid, full_time ให้ครบ", "red");
    return;
  }

  const btn = document.getElementById("manual-btn-text");
  btn.textContent = "⏳ กำลังส่ง...";

  const { token, studentId, courseid } = state;
  const body = {
    recid, openid,
    student_id:  studentId,
    itemid,      lessonid,
    lesson_type: "Y",
    item_type:   itemType,
    courseid:    Number(courseid),
    full_time:   fullTime,
    view_time:   fullTime,
    percent:     100
  };

  console.log("manual setLearnProgress body:", body);

  try {
    const res  = await fetch(`https://e-ed.e-tech.ac.th/api/setLearnProgress?token=${token}`, {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify(body)
    });
    const text = await res.text();
    console.log("setLearnProgress response:", text);
    let result; try { result = JSON.parse(text); } catch { result = {}; }

    if (res.ok) {
      showManualMsg(`✓ Mark สำเร็จ! itemid ${itemid}`, "emerald");
      showToast(`✓ Mark ครบแล้ว! (itemid: ${itemid})`, "emerald");
    } else {
      showManualMsg("ไม่สำเร็จ: " + (result.message || result.error || res.status), "red");
    }
  } catch(e) {
    showManualMsg("ส่งไม่สำเร็จ: " + e.message, "red");
  } finally {
    btn.textContent = "Mark เป็นดูครบ 100%";
  }
}

function showManualMsg(msg, color) {
  const el = document.getElementById("manual-msg");
  if (!el) return;
  const cls = color === "emerald"
    ? "bg-emerald-50 border border-emerald-200 text-emerald-800"
    : "bg-red-50 border border-red-200 text-red-700";
  el.className = `text-sm px-4 py-3 rounded-xl ${cls}`;
  el.textContent = msg;
  el.classList.remove("hidden");
}

function videoCardHTML(itemid, title, fullTime, pct, isDone) {
  return `
    <div class="bg-white rounded-2xl border ${isDone?"border-emerald-200":"border-slate-100"} overflow-hidden card-hover">
      <div class="aspect-video bg-gradient-to-br from-slate-800 to-slate-900 flex items-center justify-center relative">
        <div class="w-14 h-14 rounded-full bg-white/10 border-2 border-white/30 flex items-center justify-center">
          <svg class="w-7 h-7 text-white ml-1" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
        </div>
        <div class="absolute top-2 right-2 text-xs ${isDone?"bg-emerald-500":"bg-black/60"} text-white px-2 py-0.5 rounded-full font-medium">
          ${isDone ? "✓ ครบ" : pct + "%"}
        </div>
      </div>
      <div class="px-4 py-3">
        <p class="text-sm font-semibold text-slate-800 leading-snug line-clamp-2">${title}</p>
        <div class="flex items-center justify-between mt-1.5">
          <span class="text-xs text-slate-400">itemid: ${itemid}</span>
          ${fullTime ? `<span class="text-xs text-slate-400">${fmtTime(fullTime)}</span>` : ""}
        </div>
        <div class="mt-2 h-1 bg-slate-100 rounded-full overflow-hidden">
          <div class="${isDone?"bg-emerald-500":"bg-indigo-400"} h-full rounded-full" style="width:${Math.min(pct,100)}%"></div>
        </div>
        <button id="btn-mark-${itemid}" onclick="markFromCard(${itemid})"
          class="mt-3 w-full py-2 rounded-xl text-xs font-semibold transition-all ${isDone
            ? "bg-emerald-50 text-emerald-700 border border-emerald-200 cursor-default"
            : "bg-indigo-600 hover:bg-indigo-700 text-white"}">
          ${isDone ? "✓ ดูครบแล้ว" : "▶ Mark เป็นดูครบ 100%"}
        </button>
      </div>
    </div>`;
}

async function markFromCard(itemid) {
  const child = videoCache[itemid];
  if (!child) return;
  const { token, recid, studentId, courseid } = state;
  const fullTime = child.full_time || child.fullTime || 0;
  const btn = document.getElementById(`btn-mark-${itemid}`);
  if (btn) { btn.textContent = "⏳..."; btn.disabled = true; }

  const body = {
    recid:       Number(recid) || child.recid,
    openid:      child.openid || child.lessonid || 0,
    student_id:  studentId,
    itemid:      child.itemid || itemid,
    lessonid:    child.lessonid || itemid,
    lesson_type: child.lesson_type || "Y",
    item_type:   child.item_type || "M",
    courseid:    Number(courseid),
    full_time:   fullTime, view_time: fullTime, percent: 100
  };

  try {
    const res = await fetch(`https://e-ed.e-tech.ac.th/api/setLearnProgress?token=${token}`, {
      method: "POST", headers: { "Content-Type": "application/json" }, body: JSON.stringify(body)
    });
    const text = await res.text();
    if (res.ok) {
      child.percent = 100;
      if (btn) { btn.textContent = "✓ ดูครบแล้ว"; btn.className = "mt-3 w-full py-2 rounded-xl text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200 cursor-default"; btn.disabled = false; }
      showToast(`✓ Mark ครบแล้ว!`, "emerald");
    } else {
      if (btn) { btn.textContent = "▶ Mark เป็นดูครบ 100%"; btn.disabled = false; }
      showToast("ไม่สำเร็จ: " + res.status, "red");
    }
  } catch(e) {
    if (btn) { btn.textContent = "▶ Mark เป็นดูครบ 100%"; btn.disabled = false; }
    showToast("Error: " + e.message, "red");
  }
}

// ── Toast notification ─────────────────────────────────────────
function showToast(msg, color = "emerald") {
  const colors = {
    emerald: "bg-emerald-600 text-white",
    red:     "bg-red-600 text-white"
  };
  const t = document.createElement("div");
  t.className = `fixed bottom-6 left-1/2 -translate-x-1/2 z-50 px-5 py-3 rounded-2xl text-sm font-medium shadow-lg ${colors[color]} transition-all`;
  t.style.animation = "fadeIn 0.3s ease";
  t.textContent = msg;
  document.body.appendChild(t);
  setTimeout(() => t.remove(), 3500);
}

// ── Helpers ────────────────────────────────────────────────────
function cleanText(t) { return String(t||"").replace(/<[^>]*>/g,"").replace(/&nbsp;/g," ").trim(); }
function escHtml(t)   { return String(t||"").replace(/'/g,"&#39;"); }
function fmtTime(s)   { const m=Math.floor(s/60),sec=s%60; return `${m}:${String(sec).padStart(2,"0")}`; }

function spinnerHTML(msg) {
  return `<div class="flex items-center justify-center gap-3 py-16 text-slate-400">
    <svg class="w-5 h-5 animate-spin text-indigo-400" fill="none" viewBox="0 0 24 24">
      <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
      <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4l3-3-3-3V4a10 10 0 100 20v-4l-3 3 3 3v-4a8 8 0 01-8-8z"/>
    </svg>
    <span class="text-sm">${msg}</span>
  </div>`;
}
function errHTML(msg) {
  return `<div class="flex flex-col items-center justify-center gap-2 py-16 text-red-400">
    <svg class="w-9 h-9" fill="none" stroke="currentColor" viewBox="0 0 24 24">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
    </svg>
    <p class="text-sm font-medium">${msg}</p>
  </div>`;
}

// Enter key support
document.addEventListener("keydown", e => {
  if (e.key === "Enter" && !document.getElementById("page-login").classList.contains("hidden")) doLogin();
});
</script>
</body>
</html>