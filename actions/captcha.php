<?php
session_start();

$caracteres = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
$codigo = '';

for ($i = 0; $i < 5; $i++) {
    $codigo .= $caracteres[random_int(0, strlen($caracteres) - 1)];
}

$_SESSION['captcha'] = $codigo;

header('Content-Type: image/svg+xml');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
?>
<svg xmlns="http://www.w3.org/2000/svg" width="170" height="58" viewBox="0 0 170 58">
    <rect width="170" height="58" rx="8" fill="#eef2f8"/>
    <path d="M8 43 C42 13, 69 67, 102 29 S147 30, 162 12" fill="none" stroke="#d6a84f" stroke-width="3" opacity="0.75"/>
    <path d="M12 17 L158 44" stroke="#b8c2d6" stroke-width="2" opacity="0.55"/>
    <circle cx="28" cy="42" r="3" fill="#21314f" opacity="0.35"/>
    <circle cx="136" cy="18" r="4" fill="#21314f" opacity="0.28"/>
    <text x="50%" y="54%" dominant-baseline="middle" text-anchor="middle"
          font-family="Arial, Helvetica, sans-serif" font-size="28" font-weight="700"
          letter-spacing="5" fill="#17233a">
          <?php echo htmlspecialchars($codigo); ?>
    </text>
</svg>
