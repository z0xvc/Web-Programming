<?php
session_start();
if (!isset($_SESSION['reading_csrf'])) $_SESSION['reading_csrf']=bin2hex(random_bytes(32));
function e($s){return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');}
?>
<!doctype html><html lang="ru"><meta charset="utf-8"><title>Проверка прямых HTTP-запросов</title>
<style>body{font:18px/1.5 Segoe UI;margin:35px;color:#243244;max-width:1000px}button{padding:10px;margin:6px}pre{background:#edf4ff;padding:20px;white-space:pre-wrap}label{display:block;margin:10px}select{font:inherit}</style>
<h1>Проверка прямых HTTP-запросов</h1><p>Буц Иван Алексеевич · БИ-401. Запрос отправляется работающему локальному PHP-серверу.</p>
<h2>ЛР10. Проверка неверных данных</h2>
<form action="../labs/lab10/reading-list.php" method="post"><input type="hidden" name="csrf" value="<?=e($_SESSION['reading_csrf'])?>"><input type="hidden" name="id" value="abc"><button name="action" value="add">Передать id=abc</button></form>
<form action="../labs/lab10/reading-list.php" method="post"><input type="hidden" name="id" value="1"><button name="action" value="add">Передать запрос без CSRF</button></form>
<h2>ЛР13 и РГР. Прямой POST к API</h2>
<label>Сервер API <select id="target"><option value="../labs/lab13/api-news.php">ЛР13</option><option value="../rgr-variant-04/api-news.php">РГР</option></select></label>
<button id="send" type="button">Отправить POST без административного токена</button>
<pre id="result" role="status">Запрос ещё не отправлен.</pre>
<script>
document.querySelector('#send').addEventListener('click',async()=>{
 const out=document.querySelector('#result');out.textContent='Отправка запроса…';
 try{const response=await fetch(document.querySelector('#target').value,{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({action:'create',title:'Проверка прямого запроса',content:'Эта строка не должна попасть в базу без прав администратора.',level:'Город'})});
 out.textContent='HTTP '+response.status+'\nContent-Type: '+response.headers.get('Content-Type')+'\n\n'+JSON.stringify(await response.json(),null,2);
 }catch(error){out.textContent='Ошибка сети: '+error.message;}
});
</script></html>
