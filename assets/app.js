document.addEventListener('DOMContentLoaded',()=>{
 document.querySelectorAll('[data-confirm]').forEach(link=>{
  link.addEventListener('click',event=>{
   if(!window.confirm(link.dataset.confirm||'Подтвердить действие?')) event.preventDefault();
  });
 });
 const form=document.getElementById('quizForm');
 if(form){
  const fields=[...form.querySelectorAll('.question')],next=document.getElementById('nextQuestion'),finish=document.getElementById('finishQuiz'),count=document.getElementById('quizCount');let current=0;
  function show(){fields.forEach((f,i)=>f.hidden=i!==current);count.textContent=(current+1)+' / '+fields.length;next.hidden=current===fields.length-1;finish.hidden=current!==fields.length-1;}
  next.addEventListener('click',()=>{if(!fields[current].querySelector('input:checked')){alert('Выбери один вариант ответа.');return;}current++;show();});
  finish.addEventListener('click',e=>{if(!fields[current].querySelector('input:checked')){e.preventDefault();alert('Выбери один вариант ответа.');}});
  form.addEventListener('submit',e=>{if(!fields[current].querySelector('input:checked')){e.preventDefault();alert('Выбери один вариант ответа.');}});
  show();
 }
 const pro=document.getElementById('proButton');if(pro)pro.addEventListener('click',()=>alert('Оформление подписки пока не подключено.'));
});
