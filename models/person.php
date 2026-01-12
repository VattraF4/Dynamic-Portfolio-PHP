<?php
class Person
{
    private $data = [];
    private $jsonFile = __DIR__ . '/../data/person.json';
    private static $jsonFileSample = __DIR__ . '/../data/person.json';
    
    public static function getJsonFile()
    {
        return realpath(self::$jsonFileSample) ;
    }
    public function __construct()
    {
        $this->loadData();
    }

    // Load data from JSON file
    public function loadData()
    {
        if (file_exists($this->jsonFile)) {
            $json = file_get_contents($this->jsonFile);
            $data = json_decode($json, true);

            if (json_last_error() === JSON_ERROR_NONE) {
                $this->data = $data;
            } else {
                $this->data = $this->getDefaultData();
            }
        } else {
            $this->data = $this->getDefaultData();
            $this->saveData();
        }
    }

    // Save data to JSON file
    private function saveData()
    {
        // Create data directory if it doesn't exist
        $dir = dirname($this->jsonFile);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        file_put_contents($this->jsonFile, json_encode($this->data, JSON_PRETTY_PRINT));
    }

    // Get default/empty data structure
    private function getDefaultData()
    {
        return [
            'personal' => [
                'first_name' => 'Vattra',
                'last_name' => 'RA',
                'email' => 'vattraramo13@gmail.com',
                'phone' => ['0975361899,09696661'],
                'location' => 'Phnom Penh, Cambodia',
                'title' => 'Full Stack Web Developer',
                'description' => 'I create beautiful, functional websites with clean code and modern design principles. Passionate about user experience and responsive design.',
                'status' => 'Available',
                'image' => 'vattra_profile.png',
                'about_image' => 'about.jpge'
            ],
            'social' => [
                'github' => 'https://github.com/VattraF4',
                'linkedin' => '',
                'twitter' => '',
                'instagram' => '',
                'facebook' => 't.me/Vattra_F4'
            ],
            'skills' => [
                [
                    'name' => 'HTML5',
                    'percentage' => 85,
                    'icon' => 'fab fa-html5',
                    'description' => ''
                ]
            ],
            'projects' => [
                [
                    'title' => 'Tracking Project and Invoice Alerting',
                    'category' => 'app',
                    'description' => 'This project is build for tracking some project on my job and giving me alert while telegram_bot to group Telegram when invoice due date.<br> This help me to track all invoice that issued to clients.',
                    'tags' => ['PHP','HTML','MySQL','Telegram_Bot','CSS'],
                    'link' => 'https://github.com/VattraF4/invoicetracking'
                ]
            ],
            'education' => [],
            'experience' => []
        ];
    }

    // GET METHODS
    public function getAllData()
    {
        return $this->data;
    }

    public function get($key, $default = '')
    {
        $keys = explode('.', $key);
        $value = $this->data;

        foreach ($keys as $k) {
            if (isset($value[$k])) {
                $value = $value[$k];
            } else {
                return $default;
            }
        }

        return $value;
    }

    public function __get($name)
    {
        return $this->get($name);
    }

    // SET METHODS
    public function set($key, $value)
    {
        $keys = explode('.', $key);
        $data = &$this->data;

        // Navigate through nested structure
        foreach ($keys as $k) {
            if (!isset($data[$k])) {
                $data[$k] = [];
            }
            $data = &$data[$k];
        }

        $data = $value;
        $this->saveData(); // Auto-save when data changes
        return $this;
    }

    // Update multiple values at once
    public function updateFromArray($dataArray)
    {
        foreach ($dataArray as $key => $value) {
            $this->set($key, $value);
        }
        return $this;
    }

    // For backward compatibility
    public function getFullName()
    {
        return $this->get('personal.first_name') . ' ' . $this->get('personal.last_name');
    }

    public function getFirstName()
    {
        return $this->get('personal.first_name');
    }
    public function getLastName()
    {
        return $this->get('personal.last_name');
    }
    public function getEmail()
    {
        return $this->get('personal.email');
    }
    public function getPhone()
    {
        return $this->get('personal.phone');
    }
    public function getLocation()
    {
        return $this->get('personal.location');
    }
    public function getStatus()
    {
        return $this->get('personal.status');
    }
    public function getSkill()
    {
        return $this->get('personal.title');
    }
    public function getDescription(){
        return $this->get('personal.description');
    }
    public function getImage(){
        return $this->get('personal.image');
    }

    // Array operations
    public function addItem($key, $item)
    {
        $array = $this->get($key, []);
        if (!is_array($array)) {
            $array = [];
        }
        $array[] = $item;
        $this->set($key, $array);
        return $this;
    }

    public function removeItem($key, $index)
    {
        $array = $this->get($key, []);
        if (isset($array[$index])) {
            array_splice($array, $index, 1);
            $this->set($key, $array);
        }
        return $this;
    }

    // Reset to defaults
    public function resetData()
    {
        $this->data = $this->getDefaultData();
        $this->saveData();
        return $this;
    }

    // Export as JSON
    public function toJson()
    {
        return json_encode($this->data, JSON_PRETTY_PRINT);
    }

    // Import from JSON
    public function fromJson($json)
    {
        $data = json_decode($json, true);
        if ($data !== null) {
            $this->data = $data;
            $this->saveData();
        }
        return $this;
    }

    }
?>