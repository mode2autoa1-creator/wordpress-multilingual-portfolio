
/* Every mailto: link on the site opens the contact pop-up form instead of the mail client. Modifier clicks (Ctrl, Cmd, Shift, Alt, non-primary button) keep the normal mailto:, and so does any page where the pop-up is missing or JavaScript is off. */
function solution_studio_v2_email_popup_js(): string
{
    return "(function(){document.addEventListener('click',function(e){if(e.defaultPrevented||e.button!==0||e.ctrlKey||e.metaKey||e.shiftKey||e.altKey){return;}var t=e.target;if(!t||!t.closest){return;}var a=t.closest('a[href^=\"mailto:\"]');if(!a){return;}var trigger=document.querySelector('[data-contact-modal-trigger]');var modal=document.querySelector('[data-contact-modal]');if(!trigger||!modal){return;}e.preventDefault();var head=document.querySelector('[data-header-contact-modal]');var delay=0;if(head&&!head.hidden){var close=head.querySelector('[data-header-contact-modal-close]');if(close){close.click();delay=260;}}window.setTimeout(function(){trigger.click();if(modal.hidden){window.location.href=a.href;}},delay);},true);})();";
}

function solution_studio_v2_email_popup_print(): void
{
    if (is_admin() || is_feed() || (defined('REST_REQUEST') && REST_REQUEST)) {
        return;
    }

    echo '<script id="ss-email-popup">' . solution_studio_v2_email_popup_js() . '</script>' . "\n";
}
add_action('wp_footer', 'solution_studio_v2_email_popup_print', 99);
/* end email pop-up */
