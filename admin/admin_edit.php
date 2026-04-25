<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])||$_SESSION['admin_logged_in']!==true){header('Location:admin_login.php');exit;}
require_once '../server/connectDB.php';
$id=intval($_GET['id']??0);
if($id<=0){header('Location:admin_dashboard.php');exit;}
$stmt=$conn->prepare("SELECT b.*,r.name as room_name FROM bookings b JOIN rooms r ON b.room_id=r.id WHERE b.id=?");
$stmt->bind_param("i",$id);$stmt->execute();$booking=$stmt->get_result()->fetch_assoc();$stmt->close();
if(!$booking){header('Location:admin_dashboard.php');exit;}
$purposeOptions=['ประชุมกลุ่มสาระการเรียนรู้','ประชุมกลุ่มงาน','ประชุมนักเรียน','จัดการอบรม','ใช้ในการประเมิน','ใช้ในการจัดการเรียนการสอน'];
$isCustomPurpose=!in_array($booking['purpose'],$purposeOptions);
?><!DOCTYPE html><html lang="th"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<script defer src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.js"></script>
<script defer src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<title>แก้ไขการจอง #<?=$booking['id']?></title>
<style>
*{font-family:'Prompt',sans-serif}
:root{--fc-border-color:#fce7f3;--fc-button-bg-color:#be185d;--fc-button-border-color:#be185d;--fc-button-hover-bg-color:#ec4899;--fc-button-hover-border-color:#ec4899;--fc-button-active-bg-color:#9d174d;--fc-today-bg-color:#fdf2f8}
.fc{font-family:'Prompt',sans-serif}.fc-toolbar-title{color:#be185d!important;font-size:1.2rem!important;font-weight:700}
.fc-daygrid-day-number{text-decoration:none!important;color:#4b5563}
.today-highlight .fc-daygrid-day-frame{background-color:#fbb6ce!important;border-radius:8px}
.today-highlight .fc-daygrid-day-number{color:#be185d!important;font-weight:bold}
.fc-daygrid-day-top{align-items:center!important;justify-content:center!important;padding-top:4px}
.selected-day .fc-daygrid-day-frame{background-color:#be185d!important;border-radius:8px}
.selected-day .fc-daygrid-day-number{color:white!important}
.time-slot{transition:all .15s ease;cursor:pointer}
.time-slot:hover:not(.booked):not(.disabled){background-color:#ec4899!important;color:white}
.time-slot.selected{background-color:#be185d!important;color:white!important;font-weight:600}
.time-slot.booked{text-decoration:line-through;color:#9ca3af;background-color:#f3f4f6!important;cursor:not-allowed}
.time-slot.disabled{color:#d1d5db;background-color:#f9fafb!important;cursor:not-allowed}
.form-input:focus{border-color:#ec4899!important;outline:none;box-shadow:0 0 0 2px rgba(236,72,153,.2)}
.room-card{transition:all .2s ease}.room-card:hover{transform:translateY(-2px);box-shadow:0 4px 12px rgba(0,0,0,.1)}
.room-card.active{border-color:#be185d!important;background-color:#fdf2f8!important;box-shadow:0 0 0 2px #be185d}
.step-section{display:none}.step-section.visible{display:block;animation:fadeIn .3s ease}
@keyframes fadeIn{from{opacity:0;transform:translateY(10px)}to{opacity:1;transform:translateY(0)}}
</style></head>
<body class="bg-gray-50 min-h-screen">
<nav class="bg-pink-800 text-white shadow-md sticky top-0 z-50">
<div class="container mx-auto px-4 py-3 flex justify-between items-center">
<div class="flex items-center gap-3"><span class="text-2xl">⚙️</span><span class="font-bold text-lg">แก้ไขการจอง #<?=$booking['id']?></span></div>
<div class="flex items-center gap-4">
<a href="admin_dashboard.php" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition">← กลับ Dashboard</a>
</div></div></nav>

<div class="container mx-auto p-4 max-w-4xl">
<div class="flex items-center justify-center my-6">
<div id="step-circle-1" class="rounded-full h-10 w-10 bg-pink-500 border-2 border-pink-500 flex items-center justify-center text-white font-bold text-sm">1</div>
<div id="step-line-1" class="w-24 sm:w-32 h-1 bg-gray-300 transition-colors duration-300"></div>
<div id="step-circle-2" class="rounded-full h-10 w-10 bg-gray-200 border-2 border-gray-300 flex items-center justify-center text-gray-400 font-bold text-sm">2</div>
<div id="step-line-2" class="w-24 sm:w-32 h-1 bg-gray-300 transition-colors duration-300"></div>
<div id="step-circle-3" class="rounded-full h-10 w-10 bg-gray-200 border-2 border-gray-300 flex items-center justify-center text-gray-400 font-bold text-sm">3</div>
<div id="step-line-3" class="w-24 sm:w-32 h-1 bg-gray-300 transition-colors duration-300"></div>
<div id="step-circle-4" class="rounded-full h-10 w-10 bg-gray-200 border-2 border-gray-300 flex items-center justify-center text-gray-400 font-bold text-sm">4</div>
</div>

<div id="section-1" class="step-section visible bg-white border border-gray-200 rounded-xl p-5 shadow-sm mb-4">
<h2 class="text-lg font-semibold text-gray-800 mb-4">1. เลือกห้องประชุม</h2>
<div id="roomCards" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3"></div></div>

<div id="section-2" class="step-section bg-white border border-gray-200 rounded-xl p-5 shadow-sm mb-4">
<h2 class="text-lg font-semibold text-gray-800 mb-4">2. เลือกวันที่</h2>
<div id="calendar" class="max-w-md mx-auto"></div>
<div id="selectedDateDisplay" class="text-center mt-3 text-pink-700 font-semibold hidden"></div></div>

<div id="section-3" class="step-section bg-white border border-gray-200 rounded-xl p-5 shadow-sm mb-4">
<h2 class="text-lg font-semibold text-gray-800 mb-4">3. เลือกเวลา</h2>
<div class="bg-gray-50 rounded-xl p-4 mb-4"><div class="text-sm font-semibold text-gray-700 mb-3">🕑 เวลาเริ่มต้น</div>
<div id="startTimeSlots" class="grid grid-cols-5 sm:grid-cols-7 lg:grid-cols-9 gap-2"></div></div>
<div id="endTimeContainer" class="bg-gray-50 rounded-xl p-4 hidden"><div class="text-sm font-semibold text-gray-700 mb-3">🕑 เวลาสิ้นสุด</div>
<div id="endTimeSlots" class="grid grid-cols-5 sm:grid-cols-7 lg:grid-cols-9 gap-2"></div></div></div>

<div id="section-4" class="step-section bg-white border border-gray-200 rounded-xl p-5 shadow-sm mb-4">
<h2 class="text-lg font-semibold text-gray-800 mb-4">4. รายละเอียดการจอง</h2>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-5">
<div><label class="text-sm text-gray-600">ชื่อผู้จอง <span class="text-red-500">*</span></label>
<input id="inputName" type="text" value="<?=htmlspecialchars($booking['booked_by'])?>" class="form-input border border-pink-200 w-full p-2.5 rounded-lg mt-1 text-sm"></div>
<div><label class="text-sm text-gray-600">เบอร์โทรศัพท์ <span class="text-red-500">*</span></label>
<input id="inputTel" type="tel" maxlength="10" value="<?=htmlspecialchars($booking['tel'])?>" class="form-input border border-pink-200 w-full p-2.5 rounded-lg mt-1 text-sm"></div>
<div><label class="text-sm text-gray-600">จำนวนผู้เข้าร่วม <span class="text-red-500">*</span></label>
<input id="inputPeople" type="number" min="1" max="9999" value="<?=$booking['people']?>" oninput="checkBookingCapacity()" class="form-input border border-pink-200 w-full p-2.5 rounded-lg mt-1 text-sm">
<div id="capacityWarning" class="hidden mt-2 text-red-600 text-xs font-medium"></div></div>
<div><label class="text-sm text-gray-600">วัตถุประสงค์ <span class="text-red-500">*</span></label>
<select id="selectPurpose" onchange="toggleCustomPurpose()" class="form-input border border-pink-200 w-full p-2.5 rounded-lg mt-1 text-sm bg-white">
<option value="" disabled selected hidden>-- เลือกวัตถุประสงค์ --</option>
<?php foreach($purposeOptions as $opt):?>
<option value="<?=$opt?>" <?=($booking['purpose']===$opt)?'selected':''?>><?=$opt?></option>
<?php endforeach;?>
<option value="other" <?=$isCustomPurpose?'selected':''?>>อื่นๆ (โปรดระบุ)</option>
</select>
<input id="inputPurpose" type="text" placeholder="ระบุวัตถุประสงค์อื่นๆ" value="<?=$isCustomPurpose?htmlspecialchars($booking['purpose']):''?>" class="form-input border border-pink-200 w-full p-2.5 rounded-lg mt-2 text-sm <?=$isCustomPurpose?'':'hidden'?>">
</div></div>
<div id="bookingSummary" class="bg-pink-50 rounded-xl p-4 mb-5">
<div class="text-base font-semibold text-pink-800 mb-2">📋 สรุปการจอง</div>
<div class="grid grid-cols-[auto_1fr] gap-x-4 gap-y-1 text-sm">
<span class="text-gray-500">ห้องประชุม :</span><span id="sumRoom" class="text-gray-800 font-medium">-</span>
<span class="text-gray-500">วันที่ :</span><span id="sumDate" class="text-gray-800 font-medium">-</span>
<span class="text-gray-500">เวลา :</span><span id="sumTime" class="text-gray-800 font-medium">-</span>
</div></div>
<button onclick="confirmBooking()" class="w-full bg-pink-600 hover:bg-pink-700 text-white p-3 rounded-lg font-medium transition text-sm">💾 บันทึกการแก้ไข</button>
</div></div>

<script>
const EDIT_MODE = true;
const EDIT_ID = <?=$booking['id']?>;
const EDIT_DATA = {
    room_id: <?=$booking['room_id']?>,
    date: '<?=$booking['booking_date']?>',
    start_time: '<?=date('H:i',strtotime($booking['start_time']))?>',
    end_time: '<?=date('H:i',strtotime($booking['end_time']))?>',
};

const rooms = [
    {id:1,name:"ห้องประชุมชมพูชานัย",capacity:3000},
    {id:2,name:"ห้องประชุมบุญรักษา",capacity:20},
    {id:3,name:"ห้องประชุมศรีพรหม",capacity:35},
    {id:4,name:"ห้องโสตทัศนศึกษา",capacity:150},
    {id:5,name:"ห้องต้นคูณ",capacity:999}
];

function toggleCustomPurpose(){
    const s=document.getElementById('selectPurpose'),i=document.getElementById('inputPurpose');
    s.value==='other'?i.classList.remove('hidden'):i.classList.add('hidden');
}

function checkBookingCapacity(){
    const p=parseInt(document.getElementById('inputPeople').value)||0, w=document.getElementById('capacityWarning');
    if(!selectedRoomId||p<=0){w.classList.add('hidden');return;}
    const r=rooms.find(x=>x.id===selectedRoomId);if(!r)return;
    if(r.capacity>=999||r.id===1){w.classList.add('hidden');return;}
    if(p>r.capacity){w.textContent=`⚠️ จำนวนผู้เข้าร่วม (${p} คน) เกินความจุของห้อง ${r.name} (รองรับ ${r.capacity} คน)`;w.classList.remove('hidden');}
    else{w.classList.add('hidden');}
}

const allTimes=[];
for(let h=7;h<20;h++){allTimes.push(`${String(h).padStart(2,'0')}:00`);allTimes.push(`${String(h).padStart(2,'0')}:30`);}
allTimes.push('20:00');

let selectedRoomId=null, selectedDate='', selectedStartTime='', selectedEndTime='', bookedSlots=[], calendar;

function updateStepIndicator(s){
    for(let i=1;i<=4;i++){const c=document.getElementById(`step-circle-${i}`);
    c.className=i<=s?'rounded-full h-10 w-10 bg-pink-500 border-2 border-pink-500 flex items-center justify-center text-white font-bold text-sm transition-colors duration-300':'rounded-full h-10 w-10 bg-gray-200 border-2 border-gray-300 flex items-center justify-center text-gray-400 font-bold text-sm transition-colors duration-300';}
    for(let i=1;i<=3;i++){document.getElementById(`step-line-${i}`).className=i<s?'w-24 sm:w-32 h-1 bg-pink-400 transition-colors duration-300':'w-24 sm:w-32 h-1 bg-gray-300 transition-colors duration-300';}
}
function showStep(step){
    for(let i=1;i<=4;i++){const sec=document.getElementById(`section-${i}`);i<=step?sec.classList.add('visible'):sec.classList.remove('visible');}
    updateStepIndicator(step);
    setTimeout(()=>document.getElementById(`section-${step}`).scrollIntoView({behavior:'smooth',block:'start'}),100);
}

function renderRoomCards(){
    document.getElementById('roomCards').innerHTML=rooms.map((r,idx)=>`
    <div onclick="selectRoom(${r.id})" id="room-${r.id}" class="room-card border rounded-xl p-4 bg-white border-gray-200 hover:shadow-md cursor-pointer">
    <div class="flex justify-between items-center mb-2"><div class="w-9 h-9 rounded-full bg-pink-100 border-2 border-pink-300 flex items-center justify-center text-pink-600 font-bold text-sm">${idx+1}</div></div>
    <div class="text-base font-semibold text-pink-700">${r.name}</div>
    <div class="text-xs text-gray-500 mt-1">👥 ${r.capacity===999?'ไม่ระบุจำนวนคน':`รองรับ ${r.capacity} คน`}</div>
    </div>`).join('');
}

function selectRoom(id){
    selectedRoomId=id; selectedDate=''; selectedStartTime=''; selectedEndTime='';
    document.querySelectorAll('.room-card').forEach(el=>el.classList.remove('active'));
    document.getElementById(`room-${id}`).classList.add('active');
    updateSummary(); showStep(2); if(calendar)calendar.render();
}

function getTodayStr(){const t=new Date(),o=t.getTimezoneOffset()*60000;return(new Date(t-o)).toISOString().split('T')[0];}

document.addEventListener('DOMContentLoaded',function(){
    renderRoomCards();
    calendar=new FullCalendar.Calendar(document.getElementById('calendar'),{
        initialView:'dayGridMonth',height:'auto',
        validRange:{start:new Date()},
        dayCellClassNames:function(arg){let c=[];if(arg.dateStr===getTodayStr())c.push('today-highlight');if(arg.dateStr===selectedDate)c.push('selected-day');return c;},
        dateClick:function(info){
            selectedDate=info.dateStr; selectedStartTime=''; selectedEndTime='';
            document.querySelectorAll('.selected-day').forEach(el=>el.classList.remove('selected-day'));
            info.dayEl.classList.add('selected-day');
            const d=new Date(info.dateStr),days=['อาทิตย์','จันทร์','อังคาร','พุธ','พฤหัสบดี','ศุกร์','เสาร์'],
            months=['มกราคม','กุมภาพันธ์','มีนาคม','เมษายน','พฤษภาคม','มิถุนายน','กรกฎาคม','สิงหาคม','กันยายน','ตุลาคม','พฤศจิกายน','ธันวาคม'];
            document.getElementById('selectedDateDisplay').textContent=`📅 วัน${days[d.getDay()]}ที่ ${d.getDate()} ${months[d.getMonth()]} ${d.getFullYear()+543}`;
            document.getElementById('selectedDateDisplay').classList.remove('hidden');
            updateSummary(); fetchBookedSlots(); showStep(3);
        }
    });
    calendar.render();

    // Auto-select pre-filled values
    setTimeout(()=>{
        selectRoom(EDIT_DATA.room_id);
        setTimeout(()=>{
            selectedDate=EDIT_DATA.date;
            calendar.gotoDate(EDIT_DATA.date);
            const d=new Date(EDIT_DATA.date),days=['อาทิตย์','จันทร์','อังคาร','พุธ','พฤหัสบดี','ศุกร์','เสาร์'],
            months=['มกราคม','กุมภาพันธ์','มีนาคม','เมษายน','พฤษภาคม','มิถุนายน','กรกฎาคม','สิงหาคม','กันยายน','ตุลาคม','พฤศจิกายน','ธันวาคม'];
            document.getElementById('selectedDateDisplay').textContent=`📅 วัน${days[d.getDay()]}ที่ ${d.getDate()} ${months[d.getMonth()]} ${d.getFullYear()+543}`;
            document.getElementById('selectedDateDisplay').classList.remove('hidden');
            updateSummary();
            fetchBookedSlots(()=>{
                selectStartTime(EDIT_DATA.start_time);
                setTimeout(()=>{selectEndTime(EDIT_DATA.end_time);showStep(4);},200);
            });
            showStep(3);
        },300);
    },500);
});

function fetchBookedSlots(callback){
    if(!selectedRoomId||!selectedDate)return;
    fetch('getBookingsExclude.php',{
        method:'POST',headers:{'Content-Type':'application/x-www-form-urlencoded'},
        body:`room_id=${selectedRoomId}&date=${selectedDate}&exclude_id=${EDIT_ID}`
    }).then(r=>r.json()).then(data=>{
        bookedSlots=[];
        if(data.success&&data.bookings){
            data.bookings.forEach(b=>{
                for(let t=b.start_hour;t<b.end_hour;t+=0.5){
                    const hh=String(Math.floor(t)).padStart(2,'0'),mm=t%1===0?'00':'30';
                    bookedSlots.push(`${hh}:${mm}`);
                }
            });
        }
        renderStartTimeSlots();
        if(callback)callback();
    }).catch(()=>{renderStartTimeSlots();if(callback)callback();});
}

function renderStartTimeSlots(){
    const c=document.getElementById('startTimeSlots');
    c.innerHTML=allTimes.map(t=>{
        const isBooked=bookedSlots.includes(t), cls=isBooked?'time-slot booked':'time-slot',
        onclick=isBooked?'':`onclick="selectStartTime('${t}')"`;
        return `<div ${onclick} class="${cls} bg-pink-50 text-center rounded-lg p-2 text-sm">${t}</div>`;
    }).join('');
    document.getElementById('endTimeContainer').classList.add('hidden');
}

function selectStartTime(time){
    selectedStartTime=time; selectedEndTime='';
    document.querySelectorAll('#startTimeSlots .time-slot').forEach(el=>el.classList.remove('selected'));
    document.querySelectorAll('#startTimeSlots .time-slot').forEach(el=>{if(el.textContent.trim()===time)el.classList.add('selected');});
    renderEndTimeSlots(); updateSummary();
}

function renderEndTimeSlots(){
    const c=document.getElementById('endTimeSlots');
    document.getElementById('endTimeContainer').classList.remove('hidden');
    const si=allTimes.indexOf(selectedStartTime);
    let maxEnd=allTimes.length;
    for(let i=si+1;i<allTimes.length;i++){if(bookedSlots.includes(allTimes[i])){maxEnd=i;break;}}
    c.innerHTML=allTimes.map((t,idx)=>{
        const isBefore=idx<=si, isPast=idx>maxEnd, isBooked=bookedSlots.includes(t);
        let cls='time-slot', onclick='';
        if(isBefore||isPast)cls+=' disabled';
        else if(isBooked)cls+=' disabled';
        else onclick=`onclick="selectEndTime('${t}')"`;
        return `<div ${onclick} class="${cls} bg-pink-50 text-center rounded-lg p-2 text-sm">${t}</div>`;
    }).join('');
}

function selectEndTime(time){
    selectedEndTime=time;
    document.querySelectorAll('#endTimeSlots .time-slot').forEach(el=>el.classList.remove('selected'));
    document.querySelectorAll('#endTimeSlots .time-slot').forEach(el=>{if(el.textContent.trim()===time)el.classList.add('selected');});
    updateSummary(); showStep(4);
}

function updateSummary(){
    const r=rooms.find(x=>x.id===selectedRoomId);
    document.getElementById('sumRoom').textContent=r?r.name:'-';
    if(selectedDate){
        const d=new Date(selectedDate),days=['อาทิตย์','จันทร์','อังคาร','พุธ','พฤหัสบดี','ศุกร์','เสาร์'],
        months=['มกราคม','กุมภาพันธ์','มีนาคม','เมษายน','พฤษภาคม','มิถุนายน','กรกฎาคม','สิงหาคม','กันยายน','ตุลาคม','พฤศจิกายน','ธันวาคม'];
        document.getElementById('sumDate').textContent=`วัน${days[d.getDay()]}ที่ ${d.getDate()} ${months[d.getMonth()]} ${d.getFullYear()+543}`;
    }else document.getElementById('sumDate').textContent='-';
    document.getElementById('sumTime').textContent=(selectedStartTime&&selectedEndTime)?`${selectedStartTime} น. - ${selectedEndTime} น.`:'-';
}

function confirmBooking(){
    const name=document.getElementById('inputName').value.trim(),
    tel=document.getElementById('inputTel').value.trim(),
    people=document.getElementById('inputPeople').value,
    selPurpose=document.getElementById('selectPurpose').value,
    purpose=selPurpose==='other'?document.getElementById('inputPurpose').value.trim():selPurpose;

    if(!selectedRoomId){alert('กรุณาเลือกห้องประชุม');return;}
    if(!purpose){alert('กรุณาระบุวัตถุประสงค์');return;}
    if(!selectedDate){alert('กรุณาเลือกวันที่');return;}
    if(!selectedStartTime||!selectedEndTime){alert('กรุณาเลือกเวลา');return;}
    if(!name){alert('กรุณากรอกชื่อผู้จอง');return;}
    if(!tel||tel.length!==10){alert('กรุณากรอกเบอร์โทร 10 หลัก');return;}
    if(!people||people<1){alert('กรุณากรอกจำนวนคน');return;}
    const sr=rooms.find(r=>r.id===selectedRoomId);
    if(sr&&sr.capacity!==999&&sr.id!==1&&parseInt(people)>sr.capacity){
        document.getElementById('capacityWarning').textContent=`⚠️ จำนวนผู้เข้าร่วม (${people} คน) เกินความจุของห้อง (${sr.capacity} คน)`;
        document.getElementById('capacityWarning').classList.remove('hidden');return;
    }

    const body=`action=update&id=${EDIT_ID}&room_id=${selectedRoomId}&date=${selectedDate}&start_time=${selectedStartTime}:00&end_time=${selectedEndTime}:00&booked_by=${encodeURIComponent(name)}&tel=${encodeURIComponent(tel)}&people=${people}&purpose=${encodeURIComponent(purpose)}&status=confirmed`;
    fetch('admin_action.php',{method:'POST',headers:{'Content-Type':'application/x-www-form-urlencoded'},body:body})
    .then(()=>{alert('✅ แก้ไขการจองสำเร็จ!');window.location.href='admin_dashboard.php';})
    .catch(err=>{alert('เกิดข้อผิดพลาด');console.error(err);});
}
</script></body></html>
