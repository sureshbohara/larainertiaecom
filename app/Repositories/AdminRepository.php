<?php

namespace App\Repositories;

use App\Http\Requests\AdminRequest;
use App\Models\Admin;
use App\Services\ImageUploadService;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use App\Exceptions\Exception;

class AdminRepository
{
    protected $imageUploadService;

    public function __construct(ImageUploadService $imageUploadService){
        $this->imageUploadService = $imageUploadService;
    }

    public function all(){
        try {
            return Admin::getRecords();
        } catch (QueryException $e) {
            Log::error('Database error while retrieving admins', ['error' => $e->getMessage()]);
            throw new Exception('Database error occurred while retrieving admin data.', 0, $e);
        } catch (\Exception $e) {
            Log::error('Failed to retrieve admins', ['error' => $e->getMessage()]);
            throw new Exception('Error retrieving admin data.', 0, $e);
        }
    }

    public function store(AdminRequest $request){
        return DB::transaction(function () use ($request) {
            try {
                $data = $request->validated();
                $data['password'] = Hash::make($data['password']);

                if ($request->hasFile('image')) {
                    $data['image'] = $this->imageUploadService->uploadImage($request->file('image'));
                }
                return Admin::create($data);
            } catch (QueryException $e) {
                Log::error('Database error while creating admin', [
                    'error' => $e->getMessage(),
                    'data' => $request->except('password')
                ]);
                throw new Exception('Database error occurred while storing admin data.', 0, $e);
            } catch (\Exception $e) {
                Log::error('Failed to create admin', [
                    'error' => $e->getMessage(),
                    'data' => $request->except('password')
                ]);
                throw new Exception('Error storing admin data.', 0, $e);
            }
        });
    }

   public function update(Admin $admin, AdminRequest $request){
        return DB::transaction(function () use ($admin, $request) {
            $data = $request->validated();
            if ($request->hasFile('image')) {
                $data['image'] = $this->imageUploadService->updateImage($request->file('image'), $admin->image);
            }
            if (!empty($data['password'])) {
                $data['password'] = Hash::make($data['password']);
            } else {
                unset($data['password']);
            }
            $admin->update($data);
            return $admin->refresh();
        });
    }

   


   public function delete(Admin $admin){
        return DB::transaction(function () use ($admin) {
            try {
                if ($admin->image) {
                    $this->imageUploadService->deleteImage($admin->image);
                }
                $admin->delete();
            } catch (\Exception $e) {
                Log::error("Failed to delete admin: " . $e->getMessage());
                throw new \Exception("Error deleting admin data.", 0, $e);
            }
        });
    }


    public function find(int $id){
        try {
            return Admin::findOrFail($id);
        } catch (QueryException $e) {
            Log::error('Database error while finding admin', [
                'error' => $e->getMessage(),
                'admin_id' => $id
            ]);
            throw new Exception('Database error occurred while retrieving admin with ID ' . $id, 0, $e);
        } catch (\Exception $e) {
            Log::error('Failed to find admin', [
                'error' => $e->getMessage(),
                'admin_id' => $id
            ]);
            throw new Exception('Error retrieving admin with ID ' . $id, 0, $e);
        }
    }
}