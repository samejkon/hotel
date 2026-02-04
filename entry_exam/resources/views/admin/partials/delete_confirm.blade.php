<!-- Delete confirmation modal (partial) -->
<div id="delete-confirm-modal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.4);align-items:center;justify-content:center;z-index:1000;">
    <div style="background:#fff;padding:20px;border-radius:6px;max-width:420px;margin:0 auto;text-align:center;">
        <p style="margin-bottom:18px;">本当に削除しますか？</p>
        <div style="display:flex;gap:10px;justify-content:center;">
            <button id="confirm-delete-btn" style="padding:8px 14px;background:#dc3545;color:#fff;border:none;border-radius:4px;">はい</button>
            <button id="cancel-delete-btn" style="padding:8px 14px;background:#6c757d;color:#fff;border:none;border-radius:4px;">いいえ</button>
        </div>
    </div>
</div>

<script>
    (function(){
        var selectedFormId = null;
        document.addEventListener('click', function(e){
            var btn = e.target.closest && e.target.closest('.btn-delete');
            if(btn){
                selectedFormId = btn.getAttribute('data-form-id');
                var modal = document.getElementById('delete-confirm-modal');
                if(modal) modal.style.display = 'flex';
            }
        });
        var confirmBtn = document.getElementById('confirm-delete-btn');
        var cancelBtn = document.getElementById('cancel-delete-btn');
        if(confirmBtn){
            confirmBtn.addEventListener('click', function(){
                if(selectedFormId){
                    var form = document.getElementById(selectedFormId);
                    if(form) form.submit();
                }
            });
        }
        if(cancelBtn){
            cancelBtn.addEventListener('click', function(){
                var modal = document.getElementById('delete-confirm-modal');
                if(modal) modal.style.display = 'none';
                selectedFormId = null;
            });
        }
    })();
</script>
