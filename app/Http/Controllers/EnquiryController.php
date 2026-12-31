<?php

namespace App\Http\Controllers;

use App\Models\Enquiry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class EnquiryController extends Controller
{
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'showroom' => ['required', 'string', Rule::in(array_keys(config('showrooms')))],
            'first' => 'required|string|max:60',
            'last' => 'nullable|string|max:60',
            'email' => 'required|string|email|max:254',
            'subject' => 'nullable|string|max:100',
            'message' => 'required|string|max:1000',
            'website' => 'prohibited',
        ]);
        $back = redirect()->route('contact')->withFragment('enquiry');
        if ($validator->fails()) {
            return $back->withErrors($validator, 'enquiry')->withInput(['enquiry' => array_filter($request->only('showroom', 'first', 'last', 'email', 'subject', 'message'), 'is_string')]);
        }
        Enquiry::create($validator->safe()->except('website'));

        return $back->with('enquiry_sent', true);
    }

    public function index(Request $request)
    {
        $request->validate(['status' => ['nullable', 'string', Rule::in(Enquiry::STATUSES)]]);
        $enquiries = Enquiry::when($request->status, fn ($q, $status) => $q->where('status', $status))->latest('id')->paginate(15)->withQueryString();

        return view('admin.enquiries', compact('enquiries'));
    }

    public function update(Request $request, Enquiry $enquiry)
    {
        $enquiry->status = $request->validate(['status' => ['required', 'string', Rule::in(Enquiry::STATUSES)]])['status'];
        $enquiry->save();

        return back()->with('status', 'Enquiry status updated.');
    }
}
