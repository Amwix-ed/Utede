<?php
function limpiar($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}
?>