<?php
namespace App\View\Components;

use Illuminate\View\Component;

class Avatar extends Component
{
    public $model;
    public $size;
    public $alt;
    public $class;

    /**
     * Create a new component instance.
     */
    public function __construct($model = null, $size = 40, $alt = null, $class = '')
    {
        $this->model = $model;
        $this->size = (int) $size;
        $this->alt = $alt;
        $this->class = $class;
    }

    /**
     * Get the avatar path (storage) if available.
     */
    public function avatarPath()
    {
        // Support passing either a User, Resident, or any object containing resident->avatar or avatar
        if (! $this->model) return null;

        // If model is a User with resident relation
        if (isset($this->model->resident) && !empty($this->model->resident->avatar)) {
            return $this->model->resident->avatar;
        }

        // If model itself has avatar
        if (!empty($this->model->avatar)) {
            return $this->model->avatar;
        }

        return null;
    }

    /**
     * Compute initials for fallback
     */
    public function initials()
    {
        $name = null;
        if ($this->model) {
            if (!empty($this->model->username)) $name = $this->model->username;
            elseif (!empty($this->model->name)) $name = $this->model->name;
            elseif (!empty($this->model->email)) $name = $this->model->email;
        }
        if (! $name) return 'U';
        return strtoupper(substr($name, 0, 1));
    }

    public function render()
    {
        return view('components.avatar');
    }
}
