<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;

class ContactController extends Controller
{
    public function contact()
    {
        return view('front_end.contact');
    }

    public function insertcontact(Request $request)
    {
       
         Contact::create([
           'name' => $request->input('name'),
            'email' => $request->input('email'),
            'message' => $request->input('message'),
         ]);
            
        return redirect()->back()->with('success', 'Your message has been sent successfully!');
    } 
    
        public function contacts()
        {
            $contacts = Contact::all();
            return view('admin.contacts', compact('contacts'));
        }

        public function contactus()
        {
            return view('website.contactus');
        }

         public function destroy($id)
    {
        $contact = Contact::findOrFail($id);
        $contact->delete();

        return redirect()->back()->with('success', 'Contact deleted successfully.');
    }
}
