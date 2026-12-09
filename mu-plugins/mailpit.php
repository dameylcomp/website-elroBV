<?php
// Alleen voor development: alle mail naar Mailpit op de devbox
add_action('phpmailer_init', function ($mailer) {
    $mailer->isSMTP();
    $mailer->Host = 'host.docker.internal';
    $mailer->Port = 1025;
    $mailer->SMTPAuth = false;
});
