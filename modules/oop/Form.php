<?php
class Form
{
    private array $fields = [];
    private array $hiddenFields = [];
    private string $action;
    private string $submit;
    private string $cancelUrl;
    private string $cancelLabel;

    /**
     * Constructor: Menerima rute tujuan form (terdaftar di whitelist `index.php`),
     * label tombol simpan, serta tautan tombol batal.
     */
    public function __construct(
        string $action = '',
        string $submit = 'Simpan',
        string $cancelUrl = '',
        string $cancelLabel = 'Batal'
    ) {
        $this->action      = $action;
        $this->submit      = $submit;
        $this->cancelUrl   = $cancelUrl;
        $this->cancelLabel = $cancelLabel;
    }

    /**
     * Mendaftarkan elemen input ke dalam form (mendukung method chaining).
     * Dipanggil oleh `add.php`, `edit.php` (mengisi `$value` dari hasil
     * `Database::getById()`), dan `latihan.php` 
     */
    public function addField(
        string $name,
        string $label,
        string $type = 'text',
        array $options = [],
        $value = '',
        bool $required = false,
        string $hint = ''
    ): self {
        // Whitelist tipe input 
        $allowed = ['text', 'textarea', 'select', 'radio', 'checkbox', 'password', 'number', 'date', 'file'];
        if (!in_array($type, $allowed, true)) {
            $type = 'text';
        }

        $this->fields[] = [
            'name'     => $name,
            'label'    => $label,
            'type'     => $type,
            'options'  => $options,
            'value'    => $value,
            'required' => $required,
            'hint'     => $hint,
        ];

        return $this;
    }

    /**
     * Menambahkan input tersembunyi (`<input type="hidden">`).
     * Digunakan oleh `modules/barang/edit.php` untuk mengirim `id` barang,
     * serta `modules/oop/latihan.php` untuk membedakan `form_type`.
     */
    public function addHidden(string $name, $value): self
    {
        $this->hiddenFields[] = [
            'name'  => $name,
            'value' => $value,
        ];
        return $this;
    }

    /**
     * Sanitasi output HTML (anti-XSS) sebelum nilai data lama dari database
     * maupun label dicetak ke atribut elemen form.
     */
    private function escape($value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }

    /**
     * Merender struktur lengkap `<form>` ke halaman view/modul.
     * Menyertakan `enctype="multipart/form-data"` agar kompatibel dengan
     * fitur unggah gambar pada `modules/barang/add.php` & `edit.php`.
     */
    public function displayForm(): void
    {
        // Class `.form-grid` terhubung ke tata letak form di `assets/css/style.css`
        echo '<form method="post" action="' . $this->escape($this->action) . '" enctype="multipart/form-data" class="form-grid">';

        foreach ($this->fields as $field) {
            $name     = $this->escape($field['name']);
            $label    = $this->escape($field['label']);
            $value    = $field['value'];
            $reqAttr  = $field['required'] ? ' required' : '';

            echo '<div class="input">';
            echo '<label>' . $label . '</label>';

            switch ($field['type']) {
                case 'textarea':
                    echo '<textarea name="' . $name . '" rows="4"' . $reqAttr . '>' . $this->escape($value) . '</textarea>';
                    break;

                case 'select':
                    // Menandai `<option selected>` otomatis jika `$value` cocok (dipakai di `edit.php`)
                    echo '<select name="' . $name . '"' . $reqAttr . '>';
                    foreach ($field['options'] as $optVal => $optLabel) {
                        $selected = ((string) $value === (string) $optVal) ? ' selected' : '';
                        echo '<option value="' . $this->escape($optVal) . '"' . $selected . '>' . $this->escape($optLabel) . '</option>';
                    }
                    echo '</select>';
                    break;

                case 'radio':
                    // Menggunakan class `.choice-group` & `.choice-item` dari `assets/css/style.css`
                    echo '<div class="choice-group">';
                    foreach ($field['options'] as $optVal => $optLabel) {
                        $checked = ((string) $value === (string) $optVal) ? ' checked' : '';
                        echo '<label class="choice-item"><input type="radio" name="' . $name . '" value="' . $this->escape($optVal) . '"' . $checked . $reqAttr . '> ' . $this->escape($optLabel) . '</label>';
                    }
                    echo '</div>';
                    break;

                case 'checkbox':
                    // Menggunakan notasi array `name[]` agar mendukung pengiriman banyak nilai 
                    $selectedList = is_array($value) ? $value : [];
                    echo '<div class="choice-group">';
                    foreach ($field['options'] as $optVal => $optLabel) {
                        $checked = in_array((string) $optVal, array_map('strval', $selectedList), true) ? ' checked' : '';
                        echo '<label class="choice-item"><input type="checkbox" name="' . $name . '[]" value="' . $this->escape($optVal) . '"' . $checked . '> ' . $this->escape($optLabel) . '</label>';
                    }
                    echo '</div>';
                    break;

                case 'password':
                    echo '<input type="password" name="' . $name . '"' . $reqAttr . ' />';
                    break;

                case 'number':
                    echo '<input type="number" name="' . $name . '" value="' . $this->escape($value) . '"' . $reqAttr . ' />';
                    break;

                case 'date':
                    //  input pemilih tanggal
                    echo '<input type="date" name="' . $name . '" value="' . $this->escape($value) . '"' . $reqAttr . ' />';
                    break;

                case 'file':
                    // Digunakan oleh `add.php` dan `edit.php` untuk unggah file gambar barang
                    echo '<input type="file" name="' . $name . '" accept="image/*"' . $reqAttr . ' />';
                    break;

                default:
                    echo '<input type="text" name="' . $name . '" value="' . $this->escape($value) . '"' . $reqAttr . ' />';
                    break;
            }

            // Menampilkan keterangan tambahan di bawah field (misal info gambar lama di `edit.php`)
            if ($field['hint'] !== '') {
                echo '<small class="hint">' . $this->escape($field['hint']) . '</small>';
            }

            echo '</div>';
        }

        // Bagian tombol aksi dan hidden field (terhubung ke `.action-group` dan `.btn` di `style.css`)
        echo '<div class="submit action-group">';
        foreach ($this->hiddenFields as $hidden) {
            echo '<input type="hidden" name="' . $this->escape($hidden['name']) . '" value="' . $this->escape($hidden['value']) . '" />';
        }
        echo '<button type="submit" name="submit" value="1" class="btn btn-primary">' . $this->escape($this->submit) . '</button>';

        if ($this->cancelUrl !== '') {
            echo '<a href="' . $this->escape($this->cancelUrl) . '" class="btn btn-secondary">' . $this->escape($this->cancelLabel) . '</a>';
        }
        echo '</div>';

        echo '</form>';
    }
}
