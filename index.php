<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz Viewer</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Sarabun:wght@400;500;600;700&display=swap');
        body { font-family: 'Sarabun', sans-serif; }
    </style>
</head>

<body class="min-h-screen bg-gradient-to-br from-slate-100 to-blue-50 p-6">

    <div class="max-w-3xl mx-auto">

        <!-- Header -->
        <div class="mb-8 text-center">
            <div class="inline-flex items-center justify-center w-14 h-14 bg-blue-600 rounded-2xl mb-4 shadow-lg">
                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                </svg>
            </div>
            <h1 class="text-3xl font-bold text-slate-800">ระบบดึง Quiz</h1>
            <p class="text-slate-500 mt-1 text-sm">กรอกข้อมูลเพื่อโหลดรายการ Quiz</p>
        </div>

        <!-- Form Card -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 mb-6">
            <div class="space-y-4">

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">รหัสวิชา</label>
                    <input type="number" id="subject_id" placeholder="เช่น 4832"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition" />
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Token</label>
                    <input type="text" id="token" placeholder="กรอก Token ที่ได้รับ"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition" />
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Recid</label>
                    <input type="number" id="recid" placeholder="เช่น 1783201"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition" />
                </div>

                <button onclick="getItems()"
                    class="w-full py-3 bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white font-semibold rounded-xl transition-all duration-150 flex items-center justify-center gap-2 shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                    </svg>
                    ดึงรายการจากรหัสวิชา
                </button>

            </div>
        </div>

        <!-- Result Area -->
        <div id="result"></div>

    </div>

    <script>
        async function getQuiz(id_subject) {
            const token = document.getElementById("token").value;
            const url = `https://e-ed.e-tech.ac.th/api/quiz/${id_subject}/answer?token=${token}`;

            document.getElementById("result").innerHTML = loadingHTML("กำลังโหลด Quiz...");

            try {
                const response = await fetch(url);
                const data = await response.json();

                let html = `
                    <div class="mb-4">
                        <button onclick="getItems()"
                            class="flex items-center gap-2 text-blue-600 hover:text-blue-800 font-medium transition-colors text-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                            </svg>
                            กลับไปรายการ
                        </button>
                    </div>
                    <div class="flex items-center gap-3 mb-6">
                        <span class="text-xs font-medium bg-blue-100 text-blue-700 px-3 py-1 rounded-full">itemid: ${id_subject}</span>
                        <span class="text-sm text-slate-500">${data.length} ข้อ</span>
                    </div>
                    <div class="space-y-4">
                `;

                data.forEach((quiz, index) => {
                    const correctAnswer = quiz.choices_show_answer.find(c => c.answer === "Y");

                    html += `
                        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                            <div class="flex items-center gap-3 px-5 py-3 border-b border-slate-100 bg-slate-50">
                                <span class="flex items-center justify-center w-7 h-7 rounded-full bg-blue-600 text-white text-xs font-bold">${index + 1}</span>
                                <span class="text-xs text-slate-500 font-medium">คำถาม</span>
                            </div>
                            <div class="px-5 py-4">
                                <p class="text-slate-800 leading-relaxed">${cleanText(quiz.question)}</p>
                                <div class="mt-4 flex items-start gap-3 bg-emerald-50 border border-emerald-200 rounded-xl px-4 py-3">
                                    <svg class="w-5 h-5 text-emerald-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <div>
                                        <p class="text-xs font-semibold text-emerald-700 mb-0.5">เฉลย</p>
                                        <p class="text-emerald-800 font-medium">
                                            ${correctAnswer ? cleanText(correctAnswer.choice_text) : "ไม่พบคำตอบ"}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;
                });

                html += `</div>`;
                document.getElementById("result").innerHTML = html;

            } catch (error) {
                console.log(error);
                document.getElementById("result").innerHTML = errorHTML("โหลด Quiz ไม่สำเร็จ");
            }
        }

        function cleanText(text) {
            return String(text || "").replace(/<[^>]*>/g, "").replace(/&nbsp;/g, " ").trim();
        }

        async function getItems() {
            const recid = document.getElementById("recid").value;
            const courseid = document.getElementById("subject_id").value;
            const token = document.getElementById("token").value;

            const url = `https://e-ed.e-tech.ac.th/api/me/progress-score/${courseid}?recid=${recid}&token=${token}`;

            document.getElementById("result").innerHTML = loadingHTML("กำลังโหลดรายการ...");

            try {
                const response = await fetch(url);
                const data = await response.json();

                let html = `<div class="space-y-6">`;

                data.forEach(unit => {
                    html += `
                        <div>
                            <h2 class="text-base font-semibold text-slate-700 mb-3 flex items-center gap-2">
                                <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                                </svg>
                                ${unit.title}
                            </h2>
                            <div class="space-y-3">
                    `;

                    unit.childs.forEach(child => {
                        const score = child.stu_score ?? null;
                        const maxScore = child.item_score;
                        const percent = score !== null ? Math.round((score / maxScore) * 100) : null;

                        const scoreColor = percent === null ? "text-slate-400"
                            : percent >= 80 ? "text-emerald-600"
                            : percent >= 50 ? "text-amber-600"
                            : "text-red-600";

                        const barColor = percent === null ? "bg-slate-200"
                            : percent >= 80 ? "bg-emerald-500"
                            : percent >= 50 ? "bg-amber-500"
                            : "bg-red-500";

                        html += `
                            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm px-5 py-4">
                                <div class="flex items-start justify-between gap-3 mb-3">
                                    <div class="flex-1">
                                        <p class="font-medium text-slate-800 leading-snug">${child.title}</p>
                                        <span class="text-xs text-slate-400 mt-0.5 block">itemid: ${child.itemid}</span>
                                    </div>
                                    <div class="text-right flex-shrink-0">
                                        <span class="text-lg font-bold ${scoreColor}">
                                            ${score !== null ? score : "–"}
                                        </span>
                                        <span class="text-sm text-slate-400"> / ${maxScore}</span>
                                    </div>
                                </div>
                                ${percent !== null ? `
                                <div class="h-1.5 bg-slate-100 rounded-full overflow-hidden mb-3">
                                    <div class="h-full ${barColor} rounded-full transition-all" style="width:${percent}%"></div>
                                </div>` : `<div class="h-1.5 bg-slate-100 rounded-full mb-3"></div>`}
                                <button onclick="getQuiz(${child.itemid})"
                                    class="flex items-center gap-1.5 text-sm text-blue-600 hover:text-blue-800 font-medium transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                    เปิด Quiz นี้
                                </button>
                            </div>
                        `;
                    });

                    html += `</div></div>`;
                });

                html += `</div>`;
                document.getElementById("result").innerHTML = html;

            } catch (error) {
                console.log(error);
                document.getElementById("result").innerHTML = errorHTML("โหลดข้อมูลไม่สำเร็จ");
            }
        }

        function loadingHTML(msg) {
            return `
                <div class="flex items-center justify-center gap-3 py-12 text-slate-500">
                    <svg class="w-5 h-5 animate-spin text-blue-500" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4l3-3-3-3V4a10 10 0 100 20v-4l-3 3 3 3v-4a8 8 0 01-8-8z"/>
                    </svg>
                    <span class="text-sm">${msg}</span>
                </div>
            `;
        }

        function errorHTML(msg) {
            return `
                <div class="flex flex-col items-center justify-center gap-3 py-12 text-red-500">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <p class="text-sm font-medium">${msg}</p>
                </div>
            `;
        }
    </script>

</body>
</html>