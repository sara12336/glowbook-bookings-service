@extends('layouts.app')

@section('title', 'GlowBook | Bookings')

@section('content')
<div class="container">
<h1>{{ app()->getLocale() === 'ar' ? 'المواعيد والخدمات' : 'Appointments & Services' }}</h1>
<p>{{ app()->getLocale() === 'ar' ? 'صالون التجميل • خدمة الحجوزات • المرحلة الثانية' : 'Beauty Salon • Bookings Microservice • Phase 2' }}</p>
<small>{{ app()->getLocale() === 'ar' ? 'عرض محلي باستخدام حسابات تجريبية.' : 'Local demonstration using simulated Users API identities.' }}</small>
<section>
<label>{{ app()->getLocale() === 'ar' ? 'الدور التجريبي' : 'Demo role' }} <select id="role">
<option value="customer">{{ app()->getLocale() === 'ar' ? 'عميلة' : 'customer' }}</option>
<option value="admin">{{ app()->getLocale() === 'ar' ? 'مديرة' : 'admin' }}</option>
<option value="beautician">{{ app()->getLocale() === 'ar' ? 'خبيرة تجميل' : 'beautician' }}</option>
<option value="customer2">{{ app()->getLocale() === 'ar' ? 'عميلة ثانية' : 'customer2' }}</option>
</select>
</label>
<button onclick="refresh()">{{ app()->getLocale() === 'ar' ? 'تحديث' : 'Refresh' }}</button>
</section>
<section id="services-section">
<h2>{{ app()->getLocale() === 'ar' ? 'خدمات الصالون' : 'Salon services' }}</h2>
<div id="catalog">
</div>
<div id="manage">
<input id="sid" type="number" placeholder="{{ app()->getLocale() === 'ar' ? 'رقم الخدمة للتعديل أو الإلغاء' : 'ID for edit/delete' }}">
<input id="name" placeholder="{{ app()->getLocale() === 'ar' ? 'اسم الخدمة' : 'Service name' }}">
<input id="price" type="number" placeholder="{{ app()->getLocale() === 'ar' ? 'السعر بالريال' : 'Price SAR' }}">
<input id="duration" type="number" placeholder="{{ app()->getLocale() === 'ar' ? 'الدقائق' : 'Minutes' }}">
<button onclick="saveService(false)">{{ app()->getLocale() === 'ar' ? 'إضافة' : 'Add' }}</button>
<button onclick="saveService(true)">{{ app()->getLocale() === 'ar' ? 'تعديل' : 'Edit' }}</button>
<button onclick="act('DELETE','services/'+val('sid'))">{{ app()->getLocale() === 'ar' ? 'إلغاء التفعيل' : 'Deactivate' }}</button>
</div>
</section>
<section id="bookform">
<h2>{{ app()->getLocale() === 'ar' ? 'حجز موعد' : 'Book an appointment' }}</h2>
<label>{{ app()->getLocale() === 'ar' ? 'الخدمة' : 'Service' }} <select id="service">
</select>
</label>
<label>{{ app()->getLocale() === 'ar' ? 'خبيرة التجميل' : 'Beautician' }} <input id="beautician" type="number" value="3" min="1">
</label>
<input id="date" type="date">
<button onclick="slots()">{{ app()->getLocale() === 'ar' ? 'عرض المواعيد المتاحة' : 'Check availability' }}</button>
<select id="slot">
</select>
<button onclick="act('POST','bookings',{service_id:+val('service'),beautician_id:+val('beautician'),start_time:val('slot')})">{{ app()->getLocale() === 'ar' ? 'تأكيد الحجز' : 'Confirm booking' }}</button>
</section>
<section id="appointments-section">
<h2>{{ app()->getLocale() === 'ar' ? 'الحجوزات' : 'Appointments' }}</h2>
<div id="bookings">
</div>
</section>
<section>
<h2>{{ app()->getLocale() === 'ar' ? 'استجابة API' : 'API response' }}</h2>
<pre id="out">{{ app()->getLocale() === 'ar' ? 'جاهز' : 'Ready' }}</pre>
</section>
</div>
@endsection

@push('scripts')
<script>
@verbatim
const ar = document.documentElement.lang === 'ar';
const tr = (en, arabic) => ar ? arabic : en;

const el=id=>document.getElementById(id),val=id=>el(id).value;let tomorrow=new Date(Date.now()+86400000);el('date').value=tomorrow.toISOString().slice(0,10);const esc=s=>String(s??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));async function api(method,path,data){let r=await fetch('/api/'+path,{method,headers:{Accept:'application/json','Content-Type':'application/json',Authorization:'Bearer demo-'+val('role')},body:data===undefined?undefined:JSON.stringify(data)});let raw=await r.text(),j;try{j=JSON.parse(raw)}catch{j=raw}el('out').textContent=method+' /api/'+path+' — HTTP '+r.status+'\n'+JSON.stringify(!r.ok && j && typeof j==='object' ? {message:j.message,errors:j.errors} : j,null,2);if(!r.ok)throw Error('HTTP '+r.status);return j}async function refresh(){el('manage').hidden=val('role')!=='admin';el('bookform').hidden=!val('role').startsWith('customer');try{let s=await api('GET','services');el('catalog').innerHTML='<table><tr><th>'+tr('ID','الرقم')+'</th><th>'+tr('Name','الاسم')+'</th><th>'+tr('Price','السعر')+'</th><th>'+tr('Minutes','الدقائق')+'</th></tr>'+s.map(x=>`<tr><td>${esc(x.id)}</td><td>${esc(x.name)}${x.is_active?'':' (inactive)'}</td><td>${esc(x.price)}</td><td>${esc(x.duration_minutes)}</td></tr>`).join('')+'</table>';el('service').innerHTML=s.filter(x=>x.is_active).map(x=>`<option value="${esc(x.id)}">${esc(x.name)}</option>`).join('');let b=await api('GET','bookings');el('bookings').innerHTML='<table><tr><th>'+tr('ID','الرقم')+'</th><th>'+tr('Service','الخدمة')+'</th><th>'+tr('Start','البداية')+'</th><th>'+tr('Status','الحالة')+'</th><th>'+tr('Action','الإجراء')+'</th></tr>'+b.map(x=>`<tr><td>${esc(x.id)}</td><td>${esc(x.service?.name)}</td><td>${esc(x.start_time)}</td><td>${esc(ar ? ({confirmed:'مؤكد',pending:'قيد الانتظار',cancelled:'ملغى',completed:'مكتمل'}[x.status] || x.status) : x.status)}</td><td>${['confirmed','pending'].includes(x.status)?(val('role')==='beautician'?'':`<button onclick="act('PATCH','bookings/${Number(x.id)}/cancel')">${tr('Cancel','إلغاء')}</button>`)+( ['admin','beautician'].includes(val('role'))?`<button onclick="act('PATCH','bookings/${Number(x.id)}/complete')">${tr('Complete','إكمال')}</button>`:''):''}</td></tr>`).join('')+'</table>'}catch(e){}}async function act(m,p,d){try{await api(m,p,d);let result=el('out').textContent;await refresh();el('out').textContent=result}catch(e){}}async function slots(){try{let s=await api('GET','availability?'+new URLSearchParams({service_id:val('service'),beautician_id:val('beautician'),date:val('date')}));el('slot').innerHTML=s.slots.map(x=>`<option>${esc(x)}</option>`).join('')}catch(e){el('slot').innerHTML=''}}function saveService(edit){act(edit?'PATCH':'POST','services'+(edit?'/'+val('sid'):''),{name:val('name'),price:+val('price'),duration_minutes:+val('duration')})}el('role').onchange=refresh;refresh();
@endverbatim
</script>
@endpush
