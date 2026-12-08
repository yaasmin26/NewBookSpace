<?php

namespace App\Http\Requests\Member;

use App\Models\Member;
use Illuminate\Validation\Rule;

class UpdateMemberRequest extends StoreMemberRequest
{
    /**
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $member = $this->route('member');
        $memberId = $member instanceof Member ? $member->getKey() : $member;

        return [
            'user_id' => ['nullable', 'integer', 'exists:users,id', Rule::unique('members', 'user_id')->ignore($memberId)],
            'member_code' => ['sometimes', 'required', 'string', 'max:20', Rule::unique('members', 'member_code')->ignore($memberId)],
            'name' => ['sometimes', 'required', 'string', 'max:100'],
            'email' => ['nullable', 'string', 'email', 'max:100', Rule::unique('members', 'email')->ignore($memberId)],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string'],
            'status' => ['sometimes', 'required', 'in:active,inactive'],
        ];
    }
}
