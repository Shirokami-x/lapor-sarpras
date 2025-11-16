@props(['model', 'size' => 40, 'alt' => null, 'class' => ''])

@php
    $hasAvatar = false;
    $avatarUrl = null;
    $avatarPath = null;
    
    // Check for avatar in multiple places
    if ($model) {
        // Priority 1: User's avatar field
        if (!empty($model->avatar)) {
            $hasAvatar = true;
            $avatarPath = $model->avatar;
            // Super strong cache busting with timestamp + random + model ID + file path hash
            $cacheBuster = '?nocache=' . time() . '_' . uniqid() . '_' . md5($model->avatar . ($model->id ?? '') . ($model->updated_at ?? ''));
            $avatarUrl = asset('storage/' . $model->avatar) . $cacheBuster;
        }
        // Priority 2: Resident's avatar field
        elseif (isset($model->resident) && !empty($model->resident->avatar)) {
            $hasAvatar = true;
            $avatarPath = $model->resident->avatar;
            $cacheBuster = '?nocache=' . time() . '_' . uniqid() . '_' . md5($model->resident->avatar . ($model->id ?? '') . ($model->resident->updated_at ?? ''));
            $avatarUrl = asset('storage/' . $model->resident->avatar) . $cacheBuster;
        }
    }
    
    // Get user initials
    $username = $model->username ?? $model->name ?? 'User';
    $name = $model->name ?? $username;
    
    // Generate initials (max 2 characters)
    $words = explode(' ', trim($name));
    if (count($words) >= 2) {
        $initials = strtoupper(substr($words[0], 0, 1) . substr($words[1], 0, 1));
    } else {
        $initials = strtoupper(substr($username, 0, 2));
    }
    
    // Generate background color from username
    $colors = [
        '#FF6B6B', '#4ECDC4', '#45B7D1', '#FFA07A', '#98D8C8',
        '#F7DC6F', '#BB8FCE', '#85C1E2', '#F8B739', '#52B788',
        '#E63946', '#F77F00', '#06AED5', '#8338EC', '#FB5607',
        '#3A86FF', '#8AC926', '#FF006E', '#FFBE0B', '#C9184A'
    ];
    
    $colorIndex = array_sum(array_map('ord', str_split($username))) % count($colors);
    $bgColor = $colors[$colorIndex];
    
    $size = $size;
    $alt = $alt ?? $name;
    $cls = $class;
@endphp

@if($hasAvatar && $avatarUrl)
    {{-- Add data-avatar-path for debugging --}}
    <img src="{{ $avatarUrl }}" 
         alt="{{ $alt }}" 
         title="{{ $alt }}" 
         data-avatar-path="{{ $avatarPath }}"
         style="width:{{ $size }}px;height:{{ $size }}px;object-fit:cover;border-radius:50%;display:block;" 
         class="{{ $cls }}" 
         onerror="console.error('Avatar load failed:', this.src); this.style.display='none';this.nextElementSibling.style.display='flex';" />
    <div style="display:none;width:{{ $size }}px;height:{{ $size }}px;border-radius:50%;background:{{ $bgColor }};align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:{{ $size * 0.4 }}px;text-transform:uppercase;user-select:none;" 
         class="{{ $cls }}" 
         title="{{ $alt }}">
        {{ $initials }}
    </div>
@else
    <div style="width:{{ $size }}px;height:{{ $size }}px;border-radius:50%;background:{{ $bgColor }};display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:{{ $size * 0.4 }}px;text-transform:uppercase;user-select:none;" 
         class="{{ $cls }}" 
         title="{{ $alt }}">
        {{ $initials }}
    </div>
@endif
