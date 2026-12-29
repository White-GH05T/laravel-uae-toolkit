/* Laravel UAE Toolkit demo. The checks match the PHP classes in the package. */
const LANG = document.documentElement.lang === 'ar' ? 'ar' : 'en';

const T = {
  en: {
    hint: 'Type or paste a value above. The result updates as you type.',
    valid: 'Valid', invalid: 'Not valid', vat5: '5% VAT',
    iban: 'IBAN', uaeIban: 'UAE IBAN', eid: 'Emirates ID', trn: 'TRN format',
    phone: 'Phone number', mobile: 'UAE mobile', landline: 'UAE landline', toll_free: 'Toll-free number', shared_cost: 'Shared-cost number',
    unknown: 'Not recognised',
    ibanNotUae: 'This IBAN is not from the UAE. UAE IBANs start with AE.',
    ibanLength: n => `A UAE IBAN is AE followed by 21 digits (23 characters). This one has ${n} characters.`,
    ibanCheck: 'The check digits do not match the rest of the number, so at least one digit is wrong.',
    eidLuhn: 'It has the right shape, but the last digit does not match the Luhn check, so a digit was probably mistyped.',
    eidLength: n => `An Emirates ID has 15 digits. This one has ${n}.`,
    trnNote: '15 digits but not starting with 784, so it can only be a TRN. Confirm registration with the FTA.',
    foreign: 'This number has a country code other than +971.',
    badPrefix: p => `${p} is not a UAE mobile prefix. Valid prefixes are 050, 052, 053, 054, 055, 056, 057 and 058.`,
    mobileLength: n => `A UAE mobile has 9 digits after the 0 (like 050 123 4567). This one has ${n}.`,
    noMatch: 'This does not match any UAE mobile, landline, 800 or 600 number.',
    nothing: 'Enter an Emirates ID, a UAE phone number, a UAE IBAN, a 15-digit TRN or an amount.',
    printed: 'Printed form', bank: 'Bank code', account: 'Account number', rule: 'Laravel rule',
    formatted: 'Formatted', masked: 'Masked for display', year: 'Year block', digits: 'Digits', note: 'Note',
    e164: 'E.164', local: 'Local', intl: 'International', emirate: 'Emirate', op: 'First assigned to',
    vatAdd: 'If this is before VAT, add', vatTotal: 'Total with VAT', vatIn: 'If VAT is included, it contains', vatNet: 'Amount before VAT',
    areas: {2:'Abu Dhabi',3:'Al Ain',4:'Dubai',6:'Sharjah, Ajman, Umm Al Quwain',7:'Ras Al Khaimah',8:'Al Dhafra',9:'Fujairah'},
    employee: n => `Employee ${n}`, remove: 'Remove',
    fId: 'MoHRE person ID', fRc: 'Bank routing code', fAcc: 'IBAN or salary card number',
    fFixed: 'Fixed pay (AED)', fVar: 'Variable pay (AED)', fLeave: 'Unpaid leave days',
    eEmp: 'Employer ID must be up to 13 digits.', eErc: 'Employer bank routing code must be 9 digits.',
    eId: n => `Employee ${n}: person ID must be up to 14 digits.`,
    eRc: n => `Employee ${n}: routing code must be 9 digits.`,
    eAcc: n => `Employee ${n}: account must be 1 to 23 letters or digits.`,
    ePay: n => `Employee ${n}: pay must be a number with up to 2 decimals.`,
    eLeave: (n, max) => `Employee ${n}: leave days must be between 0 and ${max}.`,
    fixFields: 'Fix the highlighted fields to generate the file.',
    addOne: 'Add at least one employee to generate the file.',
    count: n => n === 1 ? '<b>1</b> employee' : `<b>${n}</b> employees`,
    total: 'Total',
  },
  ar: {
    hint: 'اكتب قيمة أو الصقها في الحقل أعلاه، وستظهر النتيجة أثناء الكتابة.',
    valid: 'صحيح', invalid: 'غير صحيح', vat5: 'ضريبة 5%',
    iban: 'آيبان', uaeIban: 'آيبان إماراتي', eid: 'رقم الهوية الإماراتية', trn: 'صيغة الرقم الضريبي',
    phone: 'رقم هاتف', mobile: 'هاتف متحرك إماراتي', landline: 'هاتف أرضي إماراتي', toll_free: 'رقم مجاني', shared_cost: 'رقم بتكلفة مشتركة',
    unknown: 'قيمة غير معروفة',
    ibanNotUae: 'هذا الآيبان ليس من الإمارات. يبدأ الآيبان الإماراتي بـ AE.',
    ibanLength: n => `الآيبان الإماراتي هو AE يليه 21 رقمًا (23 خانة). هذا الرقم فيه ${n} خانة.`,
    ibanCheck: 'رقما التحقق لا يطابقان بقية الرقم، لذلك يوجد رقم واحد خاطئ على الأقل.',
    eidLuhn: 'الشكل صحيح، لكن الرقم الأخير لا يطابق خوارزمية لون (Luhn)، وغالبًا كُتب أحد الأرقام بشكل خاطئ.',
    eidLength: n => `رقم الهوية الإماراتية مكوّن من 15 رقمًا. هذا الرقم فيه ${n}.`,
    trnNote: '15 رقمًا لا تبدأ بـ 784، لذلك لا يمكن أن يكون إلا رقمًا ضريبيًا. تحقّق من التسجيل لدى الهيئة الاتحادية للضرائب.',
    foreign: 'رمز الدولة في هذا الرقم ليس +971.',
    badPrefix: p => `${p} ليس رمزًا لهاتف متحرك إماراتي. الرموز الصحيحة هي 050 و052 و053 و054 و055 و056 و057 و058.`,
    mobileLength: n => `رقم الهاتف المتحرك الإماراتي فيه 9 أرقام بعد الصفر (مثل 050 123 4567). هذا الرقم فيه ${n}.`,
    noMatch: 'هذا الرقم لا يطابق أي هاتف متحرك أو أرضي أو رقم 800 أو 600 في الإمارات.',
    nothing: 'أدخل رقم هوية إماراتية أو رقم هاتف إماراتي أو آيبان إماراتي أو رقمًا ضريبيًا من 15 رقمًا أو مبلغًا.',
    printed: 'الشكل المطبوع', bank: 'رمز البنك', account: 'رقم الحساب', rule: 'قاعدة Laravel',
    formatted: 'بالتنسيق', masked: 'مخفي للعرض', year: 'خانة السنة', digits: 'الأرقام', note: 'ملاحظة',
    e164: 'E.164', local: 'محلي', intl: 'دولي', emirate: 'الإمارة', op: 'المشغّل الأصلي',
    vatAdd: 'إذا كان المبلغ قبل الضريبة، أضف', vatTotal: 'الإجمالي مع الضريبة', vatIn: 'إذا كانت الضريبة مشمولة، فهي', vatNet: 'المبلغ قبل الضريبة',
    areas: {2:'أبوظبي',3:'العين',4:'دبي',6:'الشارقة وعجمان وأم القيوين',7:'رأس الخيمة',8:'الظفرة',9:'الفجيرة'},
    employee: n => `الموظف ${n}`, remove: 'حذف',
    fId: 'الرقم الشخصي في وزارة الموارد البشرية', fRc: 'رمز توجيه البنك', fAcc: 'الآيبان أو رقم بطاقة الراتب',
    fFixed: 'الراتب الثابت (درهم)', fVar: 'الراتب المتغير (درهم)', fLeave: 'أيام الإجازة غير المدفوعة',
    eEmp: 'رقم المنشأة يجب ألا يزيد على 13 رقمًا.', eErc: 'رمز توجيه بنك صاحب العمل يجب أن يكون 9 أرقام.',
    eId: n => `الموظف ${n}: الرقم الشخصي يجب ألا يزيد على 14 رقمًا.`,
    eRc: n => `الموظف ${n}: رمز التوجيه يجب أن يكون 9 أرقام.`,
    eAcc: n => `الموظف ${n}: الحساب يجب أن يكون من 1 إلى 23 حرفًا أو رقمًا.`,
    ePay: n => `الموظف ${n}: الراتب يجب أن يكون رقمًا بخانتين عشريتين كحد أقصى.`,
    eLeave: (n, max) => `الموظف ${n}: أيام الإجازة يجب أن تكون بين 0 و${max}.`,
    fixFields: 'صحّح الحقول المظللة لإنشاء الملف.',
    addOne: 'أضف موظفًا واحدًا على الأقل لإنشاء الملف.',
    count: n => n === 1 ? '<b>موظف واحد</b>' : n === 2 ? '<b>موظفان</b>' : n <= 10 ? `<b>${n}</b> موظفين` : `<b>${n}</b> موظفًا`,
    total: 'الإجمالي',
  },
}[LANG];

const UAE = {
  luhn(d){let s=0,dbl=false;for(let i=d.length-1;i>=0;i--){let n=+d[i];if(dbl){n*=2;if(n>9)n-=9}s+=n;dbl=!dbl}return s%10===0},
  eid(v){
    v=v.trim();
    if(!/^\d{3}[- ]?\d{4}[- ]?\d{7}[- ]?\d$/.test(v))return null;
    const d=v.replace(/\D/g,'');
    return {digits:d,starts:d.startsWith('784'),luhn:UAE.luhn(d),
      formatted:`${d.slice(0,3)}-${d.slice(3,7)}-${d.slice(7,14)}-${d[14]}`,
      masked:`${d.slice(0,3)}-${d.slice(3,7)}-*****${d.slice(12,14)}-${d[14]}`,year:+d.slice(3,7)};
  },
  national(raw){
    raw=raw.trim(); if(!raw||/[^\d\s().+-]/.test(raw))return null;
    let d=raw.replace(/\D/g,''); const plus=raw.startsWith('+');
    if(d.startsWith('00971'))d=d.slice(5);
    else if(d.startsWith('971')&&(plus||d.length>=11))d=d.slice(3);
    else if(plus)return null;
    if(d.startsWith('0'))d=d.slice(1);
    return d||null;
  },
  ops:{50:'Etisalat (e&)',52:'du',53:'Virgin Mobile',54:'Etisalat (e&)',55:'du',56:'Etisalat (e&)',57:'DOMC',58:'du'},
  phone(v){
    const n=UAE.national(v); if(!n)return null;
    let type=null;
    if(/^5[02345678]\d{7}$/.test(n))type='mobile';
    else if(/^800\d{3,7}$/.test(n))type='toll_free';
    else if(/^600\d{6}$/.test(n))type='shared_cost';
    else if(/^[2346789]\d{7}$/.test(n))type='landline';
    if(!type)return {n,type:null};
    const nat = type==='mobile'?`0${n.slice(0,2)} ${n.slice(2,5)} ${n.slice(5)}`:type==='landline'?`0${n[0]} ${n.slice(1,4)} ${n.slice(4)}`:`${n.slice(0,3)} ${n.slice(3)}`;
    const intl = type==='mobile'?`+971 ${n.slice(0,2)} ${n.slice(2,5)} ${n.slice(5)}`:type==='landline'?`+971 ${n[0]} ${n.slice(1,4)} ${n.slice(4)}`:`+971 ${n.slice(0,3)} ${n.slice(3)}`;
    return {n,type,e164:'+971'+n,nat,intl,op:type==='mobile'?UAE.ops[n.slice(0,2)]:null,area:type==='landline'?T.areas[n[0]]:null};
  },
  ibanOk(i){
    const r=i.slice(4)+i.slice(0,4); let num='';
    for(const c of r)num+=/[A-Z]/.test(c)?(c.charCodeAt(0)-55):c;
    let rem=0; for(let k=0;k<num.length;k+=7)rem=Number(String(rem)+num.slice(k,k+7))%97;
    return rem===1;
  },
  fils(x){return Math.round(x*100+1e-9)},
  money(f){const s=f<0?'-':'';f=Math.abs(f);return s+Math.floor(f/100).toLocaleString('en-US')+'.'+String(f%100).padStart(2,'0')},
};

const $=s=>document.querySelector(s);
const esc=s=>String(s).replace(/[&<>"]/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'}[c]));
/* Values (numbers, codes, IBANs) always read left to right, even on the Arabic page. */
function facts(rows){return '<dl class="facts">'+rows.filter(r=>r[1]!=null&&r[1]!=='').map(([k,v,plain])=>`<div><dt>${esc(k)}</dt><dd${plain?' class="plain"':' dir="ltr"'}>${esc(v)}</dd></div>`).join('')+'</dl>'}
function good(title,rows){return `<div class="verdict"><strong>${esc(title)}</strong><span class="pill ok">${T.valid}</span></div>`+facts(rows)}
function bad(title,why){return `<div class="verdict"><strong>${esc(title)}</strong><span class="pill bad">${T.invalid}</span></div><p class="why">${esc(why)}</p>`}
const aed=f=>`AED ${UAE.money(f)}`;

function check(raw){
  const v=raw.trim();
  if(!v)return `<p class="hint">${T.hint}</p>`;

  const ib=v.replace(/\s+/g,'').toUpperCase();
  if(/^[A-Z]{2}\d/.test(ib)){
    if(!ib.startsWith('AE'))return bad(T.iban,T.ibanNotUae);
    if(!/^AE\d{21}$/.test(ib))return bad(T.uaeIban,T.ibanLength(ib.length));
    if(!UAE.ibanOk(ib))return bad(T.uaeIban,T.ibanCheck);
    return good(T.uaeIban,[[T.printed,ib.replace(/(.{4})/g,'$1 ').trim()],[T.bank,ib.slice(4,7)],[T.account,ib.slice(7)],[T.rule,'uae_iban']]);
  }

  const e=UAE.eid(v);
  if(e){
    if(e.starts&&e.luhn)return good(T.eid,[[T.formatted,e.formatted],[T.masked,e.masked],[T.year,e.year],[T.rule,'emirates_id']]);
    if(e.starts)return bad(T.eid,T.eidLuhn);
    return good(T.trn,[[T.digits,e.digits],[T.rule,'uae_trn'],[T.note,T.trnNote,true]]);
  }
  const digits=v.replace(/[\s-]/g,'');
  if(/^784\d+$/.test(digits)&&digits.length!==15)return bad(T.eid,T.eidLength(digits.length));

  const amt=v.replace(/(AED|Dhs?\.?|د\.إ\.?|درهم|,|\s)/gi,'');
  if(/^\d+(\.\d{1,2})?$/.test(amt)&&(/AED|dhs|درهم|د\.إ|[.,]/i.test(v)||digits.length<=6)&&!/^0/.test(digits)){
    const net=UAE.fils(+amt), vat=Math.round(net*5/100+1e-9), inNet=Math.round(net*100/105+1e-9);
    return `<div class="verdict"><strong dir="ltr">${aed(net)}</strong><span class="pill ok">${T.vat5}</span></div>`+
      facts([[T.vatAdd,aed(vat)],[T.vatTotal,aed(net+vat)],[T.vatIn,aed(net-inNet)],[T.vatNet,aed(inNet)],['PHP','Vat::add('+amt+')']]);
  }

  const p=UAE.phone(v);
  if(p&&p.type){
    return good(T[p.type],[[T.e164,p.e164],[T.local,p.nat],[T.intl,p.intl],[T.emirate,p.area,true],[T.op,p.op],[T.rule,p.type==='mobile'?'uae_mobile':'uae_phone']]);
  }
  if(v.startsWith('+')&&!/^\+\s*971/.test(v)&&!/^\+\s*00971/.test(v))return bad(T.phone,T.foreign);
  if(p&&/^5/.test(p.n)&&p.n.length===9)return bad(T.mobile,T.badPrefix('05'+p.n[1]));
  if(p&&/^5/.test(p.n))return bad(T.mobile,T.mobileLength(p.n.length));
  if(p)return bad(T.phone,T.noMatch);
  return bad(T.unknown,T.nothing);
}

const q=$('#q'), res=$('#result');
const run=()=>{res.innerHTML=check(q.value)};
q.addEventListener('input',run);
document.querySelectorAll('.tries button').forEach(b=>b.addEventListener('click',()=>{q.value=b.dataset.v;run();q.focus()}));
q.value='784-1990-1234567-6'; run();

/* WPS SIF builder: the same output as Wps\SifFile */
let rows=[
  {id:'1',rc:'000000000',acc:'AE070331234567890123456',fixed:'5000',variable:'750',leave:'0'},
  {id:'10012345678901',rc:'000000000',acc:'AE550260001015334566201',fixed:'3200',variable:'0',leave:'2'},
];
const empBox=$('#emps');
function field(i,k,id,label,mode,wide){
  return `<div class="field${wide?' wide':''}"><label for="${id}${i}">${label}</label><input id="${id}${i}" data-i="${i}" data-k="${k}" value="${esc(rows[i][k])}" dir="ltr"${mode?` inputmode="${mode}"`:''}></div>`;
}
function drawRows(){
  empBox.innerHTML=rows.map((r,i)=>`
    <fieldset class="emp">
      <legend class="sr">${T.employee(i+1)}</legend>
      <div class="emp-head"><span>${T.employee(i+1)}</span>${rows.length>1?`<button type="button" class="btn link" data-del="${i}">${T.remove}</button>`:''}</div>
      <div class="grid">
        ${field(i,'id','id',T.fId,'numeric')}${field(i,'rc','rc',T.fRc,'numeric')}
        ${field(i,'acc','acc',T.fAcc,'',true)}
        ${field(i,'fixed','fx',T.fFixed,'decimal')}${field(i,'variable','vr',T.fVar,'decimal')}
        ${field(i,'leave','lv',T.fLeave,'numeric')}
      </div>
    </fieldset>`).join('');
}
empBox.addEventListener('input',e=>{const t=e.target;if(t.dataset.k){rows[t.dataset.i][t.dataset.k]=t.value;build()}});
empBox.addEventListener('click',e=>{const d=e.target.dataset.del;if(d!=null){rows.splice(+d,1);drawRows();build()}});
$('#addEmp').addEventListener('click',()=>{rows.push({id:'',rc:'',acc:'',fixed:'',variable:'0',leave:'0'});drawRows();build();$('#id'+(rows.length-1)).focus()});
['#emp','#erc','#mon'].forEach(s=>$(s).addEventListener('input',build));

let file=null;
function mark(id,isBad){const el=$(id);if(el)el.setAttribute('aria-invalid',isBad?'true':'false')}
function build(){
  const errs=[]; const emp=$('#emp').value.trim(), erc=$('#erc').value.trim(), mon=$('#mon').value;
  mark('#emp',!/^\d{1,13}$/.test(emp)); if(!/^\d{1,13}$/.test(emp))errs.push(T.eEmp);
  mark('#erc',!/^\d{9}$/.test(erc)); if(!/^\d{9}$/.test(erc))errs.push(T.eErc);
  const [y,m]=(mon||'2026-11').split('-').map(Number); const last=new Date(y,m,0).getDate();
  const mm=String(m).padStart(2,'0'), start=`${y}-${mm}-01`, end=`${y}-${mm}-${last}`;
  const lines=[]; let total=0;
  rows.forEach((r,i)=>{
    const n=i+1, acc=r.acc.replace(/\s+/g,'').toUpperCase();
    const okId=/^\d{1,14}$/.test(r.id.trim()), okRc=/^\d{9}$/.test(r.rc.trim()), okAcc=/^[A-Z0-9]{1,23}$/.test(acc);
    const okFx=/^\d+(\.\d{1,2})?$/.test(r.fixed.trim()), okVr=/^\d+(\.\d{1,2})?$/.test(r.variable.trim()||'0');
    const lv=r.leave.trim()||'0', okLv=/^\d+$/.test(lv)&&+lv<=last;
    mark('#id'+i,!okId);mark('#rc'+i,!okRc);mark('#acc'+i,!okAcc);mark('#fx'+i,!okFx);mark('#vr'+i,!okVr);mark('#lv'+i,!okLv);
    if(!okId)errs.push(T.eId(n));
    if(!okRc)errs.push(T.eRc(n));
    if(!okAcc)errs.push(T.eAcc(n));
    if(!okFx||!okVr)errs.push(T.ePay(n));
    if(!okLv)errs.push(T.eLeave(n,last));
    if(okId&&okRc&&okAcc&&okFx&&okVr&&okLv){
      const fx=UAE.fils(+r.fixed), vr=UAE.fils(+(r.variable||0)); total+=fx+vr;
      lines.push(['EDR',r.id.trim().padStart(14,'0'),r.rc.trim(),acc,start,end,last,UAE.money(fx).replace(/,/g,''),UAE.money(vr).replace(/,/g,''),+lv].join(','));
    }
  });
  const now=new Date(), p2=x=>String(x).padStart(2,'0');
  const cd=`${now.getFullYear()}-${p2(now.getMonth()+1)}-${p2(now.getDate())}`, ct=p2(now.getHours())+p2(now.getMinutes());
  const scr=['SCR',emp.padStart(13,'0'),erc,cd,ct,p2(m)+y,lines.length,UAE.money(total).replace(/,/g,''),'AED',''].join(',');
  $('#sifErr').innerHTML=errs.map(e=>`<li>${esc(e)}</li>`).join('');
  if(errs.length||!lines.length){
    file=null;
    $('#sifOut').textContent=lines.length?T.fixFields:T.addOne;
    $('#sifSum').innerHTML='';
    return;
  }
  const text=[...lines,scr].join('\r\n')+'\r\n';
  const name=emp.padStart(13,'0')+String(now.getFullYear()).slice(2)+p2(now.getMonth()+1)+p2(now.getDate())+p2(now.getHours())+p2(now.getMinutes())+p2(now.getSeconds())+'.SIF';
  file={text,name};
  $('#sifOut').innerHTML=[...lines.map(esc),`<span class="t">${esc(scr)}</span>`].join('\n');
  $('#sifSum').innerHTML=`<span>${T.count(lines.length)}</span><span>${T.total} <b dir="ltr">${aed(total)}</b></span><span dir="ltr">${esc(name)}</span>`;
}
$('#dl').addEventListener('click',()=>{
  if(!file)return;
  const a=document.createElement('a');a.href=URL.createObjectURL(new Blob([file.text],{type:'text/plain'}));a.download=file.name;a.click();setTimeout(()=>URL.revokeObjectURL(a.href),1000);
});
drawRows(); build();
