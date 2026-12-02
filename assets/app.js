document.addEventListener('DOMContentLoaded',()=>{
 document.querySelectorAll('[data-confirm]').forEach(link=>{
  link.addEventListener('click',event=>{
   if(!window.confirm(link.dataset.confirm||'Подтвердить действие?')) event.preventDefault();
  });
 });
 const pro=document.getElementById('proButton');if(pro)pro.addEventListener('click',()=>alert('Оформление подписки пока не подключено.'));
});
