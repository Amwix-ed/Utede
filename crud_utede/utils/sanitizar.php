<?php
function limpiar($dato) {
    return htmlspecialchars(strip_tags(trim($dato)));
}
