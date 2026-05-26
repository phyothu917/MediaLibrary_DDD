<?php
class ItemView
{
    public static function render(array $item): string
    {
        $id = htmlspecialchars(
            (string) ($item['media_id'] ?? ''),
            ENT_QUOTES,
            'UTF-8',
        );
        $title = htmlspecialchars(
            (string) ($item['title'] ?? ''),
            ENT_QUOTES,
            'UTF-8',
        );

        $imgFile = $item['img'] ?? '';

        $imgPath = !empty($imgFile)
            ? BASE_URL . '/' . ltrim($imgFile, '/')
            : BASE_URL . '/img/no-image.png';

        return "
        <li>
            <a href='" .
            BASE_URL .
            "/Public/index.php?page=details&id={$id}'>
                <img src='{$imgPath}' alt='{$title}' />
                <p>View Details</p>
            </a>
        </li>";
    }
}
?>
