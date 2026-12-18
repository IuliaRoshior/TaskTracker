<?php
/** Отображает одинаковые страницы через нативный PHP или Twig. */
final class View
{
    public function __construct(private string $directory) {}

    /**
     * Форматирует приоритет задачи для отображения (собственный фильтр Twig).
     * @param string $priority Код приоритета.
     * @return string Человекочитаемая подпись.
     */
    public static function priorityLabel(string $priority): string
    {
        return match ($priority) {
            'high' => 'High priority', 'medium' => 'Medium priority', 'low' => 'Low priority', default => 'Unknown priority',
        };
    }

    /**
     * Выводит страницу выбранным шаблонизатором.
     * @param string $page Имя шаблона.
     * @param array $data Подготовленные данные.
     * @param string $engine native или twig.
     * @return void
     */
    public function render(string $page, array $data, string $engine = 'native'): void
    {
        if ($engine === 'twig') {
            if (!class_exists(\Twig\Environment::class)) {
                http_response_code(503);
                echo 'Twig is not installed. Run composer install in the project root. <a href="index.php?view=native">Native PHP</a>';
                return;
            }
            $twig = new \Twig\Environment(new \Twig\Loader\FilesystemLoader($this->directory . '/twig'), ['autoescape' => 'html']);
            $twig->addFilter(new \Twig\TwigFilter('priority_label', [self::class, 'priorityLabel']));
            echo $twig->render($page . '.twig', $data);
            return;
        }
        $escape = static fn(mixed $value): string => htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        extract($data, EXTR_SKIP);
        ob_start();
        require $this->directory . '/native/' . $page . '.php';
        $content = ob_get_clean();
        require $this->directory . '/native/layout.php';
    }
}
