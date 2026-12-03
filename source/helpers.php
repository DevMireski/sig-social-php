<?php
// Funções pequenas usadas em várias páginas.

// Escapa texto antes de ir para o HTML (evita XSS).
function h($v) { return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8'); }
