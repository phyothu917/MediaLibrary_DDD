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
            <style>
                /* Scoped clean styles for the active catalog components */
                .catalog-item-card {
                    text-decoration: none !important;
                    display: block;
                    transition: transform 0.2s ease;
                    background: none !important;
                    border: none !important;
                }
                .catalog-item-card:hover {
                    transform: translateY(-3px);
                }
                .catalog-item-card img {
                    display: block;
                    max-width: 100%;
                    height: auto;
                    border-radius: 4px;
                }
                .catalog-item-card p {
                    margin: 0.65rem 0 0 0;
                    font-size: 0.9rem;
                    font-weight: 700;
                    color: #54A498; /* Your exact retro teal color */
                    text-align: center;
                    text-transform: uppercase;
                    letter-spacing: 0.03em;
                    transition: color 0.15s ease;
                }
                .catalog-item-card:hover p {
                    text-decoration: underline !important;
                    text-underline-offset: 4px;
                    text-decoration-thickness: 1px;
                }
            </style>
            <a href='" .
            BASE_URL .
            "/Public/index.php?page=details&id={$id}' class='catalog-item-card'>
                <img src='{$imgPath}' alt='{$title}' />
                <p>View Details</p>
            </a>
        </li>";
    }
}
?>
