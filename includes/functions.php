<?php
declare(strict_types=1);

function paginate(int $total, int $perPage, int $currentPage): array
{
    $totalPages  = $perPage > 0 ? (int)ceil($total / $perPage) : 1;
    $currentPage = max(1, min($currentPage, max(1, $totalPages)));
    $offset      = ($currentPage - 1) * $perPage;

    return [
        'total'        => $total,
        'per_page'     => $perPage,
        'current_page' => $currentPage,
        'total_pages'  => $totalPages,
        'offset'       => $offset,
    ];
}

function h(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function flashMessage(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash(): ?array
{
    if (!empty($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

function paginationLinks(array $pag, string $baseUrl): string
{
    if ($pag['total_pages'] <= 1) {
        return '';
    }
    $sep = str_contains($baseUrl, '?') ? '&' : '?';
    $html = '<nav aria-label="Page navigation"><ul class="pagination pagination-sm mb-0">';

    $prev = $pag['current_page'] - 1;
    $html .= $prev >= 1
        ? '<li class="page-item"><a class="page-link" href="' . h($baseUrl . $sep . 'page=' . $prev) . '">&laquo; Prev</a></li>'
        : '<li class="page-item disabled"><span class="page-link">&laquo; Prev</span></li>';

    for ($i = 1; $i <= $pag['total_pages']; $i++) {
        $active = $i === $pag['current_page'] ? ' active' : '';
        $html  .= '<li class="page-item' . $active . '"><a class="page-link" href="' . h($baseUrl . $sep . 'page=' . $i) . '">' . $i . '</a></li>';
    }

    $next = $pag['current_page'] + 1;
    $html .= $next <= $pag['total_pages']
        ? '<li class="page-item"><a class="page-link" href="' . h($baseUrl . $sep . 'page=' . $next) . '">Next &raquo;</a></li>'
        : '<li class="page-item disabled"><span class="page-link">Next &raquo;</span></li>';

    $html .= '</ul></nav>';
    return $html;
}

function formatPrice(float $amount): string
{
    return 'RWF ' . number_format($amount, 0, '.', ',');
}

function jsonResponse(array $data, int $code = 200): void
{
    http_response_code($code);
    header('Content-Type: application/json');
    echo json_encode($data, JSON_PRETTY_PRINT);
    exit;
}
