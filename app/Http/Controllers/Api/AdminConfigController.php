<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AdminConfig;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminConfigController extends Controller
{
//admin
       public function verifyAdmin(Request $request)
    {
        try {
            $request->validate([
                'password' => 'required|string'

            ]);

            $adminConfig = AdminConfig::where('type', 'admin')->first();

            if (!$adminConfig) {
                return response()->json([
                    'valid' => false,
                    'message' => 'Admin config not found'
                ], 404);
            }

            $isValid = Hash::check($request->password, $adminConfig->password);


            return response()->json([
                'valid' => $isValid,
                'message' => $isValid ? 'Password valid' : 'Password invalid'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'valid' => false,
                'message' => 'Server error: ' . $e->getMessage()
            ], 500);
        }
    }

//delete
    public function verifyDelete(Request $request)
    {
        try {
            $request->validate([
                'password' => 'required|string'

            ]);

            $adminConfig = AdminConfig::where('type', 'delete')->first();

            if (!$adminConfig) {
                return response()->json([
                    'valid' => false,
                    'message' => 'Admin config not found'
                ], 404);
            }

            $isValid = Hash::check($request->password, $adminConfig->password);


            return response()->json([
                'valid' => $isValid,
                'message' => $isValid ? 'Password valid' : 'Password invalid'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'valid' => false,
                'message' => 'Server error: ' . $e->getMessage()
            ], 500);
        }
    }

//edit
     public function verifyEdit (Request $request)
    {
        try {
            $request->validate([
                'password' => 'required|string'
            ]);

            $adminConfig = AdminConfig::where ('type', 'edit')->first();

            if (!$adminConfig) {
                return response()->json([
                    'valid' => false,
                    'message' => 'Admin config not found'
                ], 404);
            }

            $isValid = Hash::check($request->password, $adminConfig->password);



            return response()->json([
                'valid' => $isValid,
                'message' => $isValid ? 'Password valid' : 'Password invalid'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'valid' => false,
                'message' => 'Server error: ' . $e->getMessage()
            ], 500);
        }
    }



    //upadmin
     public function updatePasswordAdmin(Request $request)
    {
        try {
            $request->validate([
                'old_password' => 'required|string',
                'new_password' => 'required|string|min:6',
                'type' => 'required|string',
                'text' => 'required|string'
            ]);

          $adminConfig = AdminConfig::where ('type','admin')->first();


            if (!$adminConfig) {
                return response()->json([
                    'success' => false,
                    'message' => 'Admin config not found'
                ], 404);
            }

            if (!Hash::check($request->old_password, $adminConfig->password)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Old password incorrect'
                ], 401);
            }

            $adminConfig->password = Hash::make($request->new_password);
            $adminConfig->text = $request->text;
            $adminConfig->save();

            return response()->json([
                'success' => true,
                'message' => 'Password updated successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Server error: ' . $e->getMessage()
            ], 500);
        }
         
    }


    
//updelete
    public function updatePasswordDelete(Request $request)
    {
        try {
            $request->validate([
                'old_password' => 'required|string',
                'new_password' => 'required|string|min:6',
                'type' => 'required|string',
                'text' => 'required|string'
            ]);

          $adminConfig = AdminConfig::where ('type','delete')->first();


            if (!$adminConfig) {
                return response()->json([
                    'success' => false,
                    'message' => 'Admin config not found'
                ], 404);
            }

            if (!Hash::check($request->old_password, $adminConfig->password)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Old password incorrect'
                ], 401);
            }

            $adminConfig->password = Hash::make($request->new_password);
            $adminConfig->text = $request->text;
            $adminConfig->save();

            return response()->json([
                'success' => true,
                'message' => 'Password updated successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Server error: ' . $e->getMessage()
            ], 500);
        }
         
    }

     
 //upedit 
public function updatePasswordEdit (Request $request) {
     {
        try {
            $request->validate([
                'old_password' => 'required|string',
                'new_password' => 'required|string|min:6',
                'type' => 'required|string',
                'text' => 'required|string'
            ]);

          $adminConfig = AdminConfig::where ('type', 'edit')->first();


            if (!$adminConfig) {
                return response()->json([
                    'success' => false,
                    'message' => 'Admin config not found'
                ], 404);
            }

            if (!Hash::check($request->old_password, $adminConfig->password)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Old password incorrect'
                ], 401);
            }

            $adminConfig->password = Hash::make($request->new_password);
            $adminConfig->text = $request->text;
            $adminConfig->save();

            return response()->json([
                'success' => true,
                'message' => 'Password updated successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Server error: ' . $e->getMessage()
            ], 500);
        }
    }
}
      public function index()
    {
        return AdminConfig::all();
    }

   
}
