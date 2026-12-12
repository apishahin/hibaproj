<?php

/**
 * ভ্যালিডেশন বার্তা — অ্যাডমিন ভাষা সেটিংস থেকে English বাছলে ব্যবহৃত হয়।
 * :attribute গুলো ফিল্ডের নাম বহন করে।
 */
return [
    'required' => 'The :attribute field is required.',
    'email' => 'The :attribute must be a valid email address.',
    'numeric' => 'The :attribute must be a number.',
    'min' => [
        'string' => 'The :attribute must be at least :min characters.',
        'numeric' => 'The :attribute must be at least :min.',
    ],
    'max' => [
        'string' => 'The :attribute may not be greater than :max characters.',
        'numeric' => 'The :attribute may not be greater than :max.',
        'file' => 'The :attribute may not be greater than :max kilobytes.',
    ],
    'unique' => 'The :attribute has already been taken.',
    'confirmed' => 'The :attribute confirmation does not match.',
    'exists' => 'The selected :attribute is invalid.',
    'image' => 'The :attribute must be an image.',
    'boolean' => 'The :attribute field must be true or false.',
    'in' => 'The selected :attribute is invalid.',
    'between' => ['numeric' => 'The :attribute must be between :min and :max.'],
    'attributes' => [
        'phone' => 'phone number',
        'email' => 'email',
        'password' => 'password',
        'title' => 'title',
        'description' => 'description',
    ],
];
