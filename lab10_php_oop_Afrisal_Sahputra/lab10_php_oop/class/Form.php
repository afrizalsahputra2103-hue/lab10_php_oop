<?php
class Form
{
    private array $fields = [];
    private string $action;
    private string $submit;

    public function __construct(string $action = "", string $submit = "Submit Form")
    {
        $this->action = $action;
        $this->submit = $submit;
    }

    public function addField(
        string $name,
        string $label,
        string $type = "text",
        array $options = [],
        $default = "",
        bool $required = false
    ): void {
        $allowed = ["text", "email", "date", "textarea", "select", "radio", "checkbox", "password"];
        if (!in_array($type, $allowed, true)) {
            $type = "text";
        }
        $this->fields[] = [
            "name"     => $name,
            "label"    => $label,
            "type"     => $type,
            "options"  => $options,
            "default"  => $default,
            "required" => $required
        ];
    }

    private function e($value): string
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
    }

    public function displayForm(): void
    {
        echo '<form action="' . $this->e($this->action) . '" method="POST">';
        echo '<table class="form-table">';

        foreach ($this->fields as $field) {
            $name = $this->e($field["name"]);
            $req  = !empty($field["required"]) ? ' required' : '';
            $def  = $field["default"] ?? "";

            echo '<tr><td><label>' . $this->e($field["label"]) . '</label></td><td>';

            switch ($field["type"]) {
                case "textarea":
                    echo '<textarea name="' . $name . '" rows="4"' . $req . '>' . $this->e($def) . '</textarea>';
                    break;

                case "select":
                    echo '<select name="' . $name . '"' . $req . '>';
                    foreach ($field["options"] as $v => $label) {
                        $selected = ((string)$def === (string)$v) ? ' selected' : '';
                        echo '<option value="' . $this->e($v) . '"' . $selected . '>' . $this->e($label) . '</option>';
                    }
                    echo '</select>';
                    break;

                case "radio":
                    foreach ($field["options"] as $v => $label) {
                        $checked = ((string)$def === (string)$v) ? ' checked' : '';
                        echo '<label class="inline-option"><input type="radio" name="' . $name . '" value="' . $this->e($v) . '"' . $checked . $req . '> ' . $this->e($label) . '</label>';
                    }
                    break;

                case "checkbox":
                    $defArr = is_array($def) ? $def : ($def !== "" ? explode(",", (string)$def) : []);
                    $defArr = array_map('trim', $defArr);
                    foreach ($field["options"] as $v => $label) {
                        $checked = in_array((string)$v, $defArr, true) ? ' checked' : '';
                        echo '<label class="inline-option"><input type="checkbox" name="' . $name . '[]" value="' . $this->e($v) . '"' . $checked . '> ' . $this->e($label) . '</label>';
                    }
                    break;

                case "password":
                    echo '<input type="password" name="' . $name . '"' . $req . '>';
                    break;

                case "email":
                    echo '<input type="email" name="' . $name . '" value="' . $this->e($def) . '"' . $req . '>';
                    break;

                case "date":
                    echo '<input type="date" name="' . $name . '" value="' . $this->e($def) . '"' . $req . '>';
                    break;

                default:
                    echo '<input type="text" name="' . $name . '" value="' . $this->e($def) . '"' . $req . '>';
            }

            echo '</td></tr>';
        }

        echo '<tr><td></td><td><button type="submit" class="btn">' . $this->e($this->submit) . '</button></td></tr>';
        echo '</table></form>';
    }
}
