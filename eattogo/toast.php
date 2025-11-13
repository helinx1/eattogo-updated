<?php
if (session_status() === PHP_SESSION_NONE) session_start();
?>
<!-- Toast notification component: include this file near the end of <body> or in a common footer -->
<style>
/* Basic toast container styling adapted from provided example */
.toast {
  position: fixed;
  right: 20px;
  top: 20px;
  min-width: 320px;
  max-width: 520px;
  padding: 16px 20px 14px 64px;
  border-radius: 8px;
  background: #fff8ea;
  color: #3a2f00;
  box-shadow: 0 6px 20px rgba(0,0,0,0.25);
  border-left: 8px solid #ffb84d;
  opacity: 0;
  transform: translateX(30px);
  pointer-events: none;
  transition: opacity 0.28s ease, transform 0.28s ease;
  z-index: 9999;
}
.toast.show {
  opacity: 1;
  transform: translateX(0);
  pointer-events: auto;
}
.toast .icon {
  position: absolute;
  left: 16px;
  top: 50%;
  transform: translateY(-50%);
  width: 36px;
  height: 36px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 18px;
}
.toast .msg { font-size: 15px; margin-right: 28px; }
.toast .close-btn {
  position: absolute;
  right: 8px;
  top: 8px;
  width: 34px;
  height: 34px;
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  border-radius: 6px;
  background: rgba(0,0,0,0.04);
}
.toast .progress {
  position: absolute;
  left: 0;
  bottom: 0;
  height: 6px;
  background: rgba(0,0,0,0.06);
  width: 100%;
  overflow: hidden;
}
.toast .progress > i { display:block; height:100%; width:0%; background: #ffd28a; transition: width linear; }

/* Types */
.toast.success { background: #e6f9ee; color:#0a5b2e; border-left-color: #39c176; }
.toast.success .progress > i { background: #3ec27b; }
.toast.error { background: #fff1f1; color:#6c1b1b; border-left-color: #e04b4b; }
.toast.error .progress > i { background: #e04b4b; }
.toast.warning { background: #fff8e6; color:#6b4b00; border-left-color: #ffb84d; }
.toast.warning .progress > i { background: #ffb84d; }
.toast.info { background: #eaf6ff; color:#0a4a66; border-left-color: #4db6ff; }
.toast.info .progress > i { background: #4db6ff; }

@media (max-width:420px){
  .toast{ left: 12px; right: 12px; min-width: auto; }
}
</style>

<div id="custom-toast" class="toast" role="status" aria-live="polite">
  <div class="icon" id="custom-toast-icon">!</div>
  <div class="msg" id="custom-toast-msg"></div>
  <div class="close-btn" id="custom-toast-close">×</div>
  <div class="progress"><i id="custom-toast-progress"></i></div>
</div>

<script>
/* Simple toast API: showToast(type, message, durationMs)
   type: 'success'|'error'|'warning'|'info' */
function showToast(type, message, duration){
  duration = duration || 5000;
  const toast = document.getElementById('custom-toast');
  const icon = document.getElementById('custom-toast-icon');
  const msg = document.getElementById('custom-toast-msg');
  const prog = document.getElementById('custom-toast-progress');

  toast.className = 'toast ' + (type || 'warning');
  msg.textContent = message || '';

  // icon by type
  const icons = { success: '✓', error: '✖', warning: '⚠', info: 'ℹ' };
  icon.textContent = icons[type] || '⚠';

  // show
  toast.classList.add('show');

  // animate progress
  prog.style.width = '0%';
  // need small delay to allow transition
  setTimeout(() => { prog.style.transition = `width ${duration}ms linear`; prog.style.width = '100%'; }, 20);

  // auto hide
  const hide = () => {
    toast.classList.remove('show');
    prog.style.transition = '';
    prog.style.width = '0%';
  };

  const t = setTimeout(hide, duration + 200);

  // close button
  const closeBtn = document.getElementById('custom-toast-close');
  const onClose = () => { clearTimeout(t); hide(); }
  closeBtn.onclick = onClose;

  // allow clicking anywhere to close
  toast.onclick = (e) => { if (e.target !== closeBtn) { clearTimeout(t); hide(); } };
}

// Auto-run server-provided flash toast if any
document.addEventListener('DOMContentLoaded', function(){
  <?php if(!empty($_SESSION['toast'])){
    $t = $_SESSION['toast'];
    // sanitize for JS string
    $type = addslashes($t['type'] ?? 'warning');
    $msg = addslashes($t['message'] ?? '');
    $dur = intval($t['duration'] ?? 5000);
    echo "showToast('{$type}','{$msg}',{$dur});";
    unset($_SESSION['toast']);
  } ?>
});
</script>
