<?php
// Affichage des messages flash
if (!empty($_SESSION['message'])) {
    $message = $_SESSION['message'];
    $type = $_SESSION['type'] ?? 'info';

    if (is_array($message)) {
        foreach ($message as $key => $text) {
            echo '<div class="container pt-3"><div class="alert alert-' . $key . ' alert-dismissible fade show" role="alert">' . $text;
            echo '<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>';
            echo '</div></div>';
        }
    } else {
        echo '<div class="container pt-3"><div class="alert alert-' . $type . ' alert-dismissible fade show" role="alert">' . $message;
        echo '<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>';
        echo '</div></div>';
    }

    unset($_SESSION['message'], $_SESSION['type']);
}
?>
