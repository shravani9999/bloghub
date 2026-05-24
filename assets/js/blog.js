// AJAX comment submission. Falls back to a full page reload if JS fails.

document.addEventListener('submit', async (e) => {
    const form = e.target.closest('form[data-ajax-comment]');
    if (!form) return;
    e.preventDefault();

    const submitBtn = form.querySelector('button[type=submit]');
    const status    = form.querySelector('[data-comment-status]');
    submitBtn.disabled = true;
    if (status) status.textContent = '';

    const body = new FormData(form);

    try {
        const res  = await fetch(form.action, { method: 'POST', body });
        const data = await res.json();

        if (!res.ok || !data.ok) {
            const msg = (data && data.error) || 'Could not submit your comment.';
            if (status) {
                status.textContent       = msg;
                status.className         = 'mt-2 small text-danger';
            } else {
                alert(msg);
            }
            return;
        }

        form.reset();
        if (status) {
            status.textContent = 'Thanks! Your comment is awaiting moderation.';
            status.className   = 'mt-2 small text-success';
        }
    } catch (err) {
        if (status) {
            status.textContent = 'Network error: ' + err.message;
            status.className   = 'mt-2 small text-danger';
        }
    } finally {
        submitBtn.disabled = false;
    }
});
