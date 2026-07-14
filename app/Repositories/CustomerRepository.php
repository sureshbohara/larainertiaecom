<?php

namespace App\Repositories;

use App\Http\Requests\CustomerRequest;
use App\Models\User;
use App\Services\ImageUploadService;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use App\Exceptions\Exception;

class CustomerRepository
{
    protected $imageUploadService;
    public function __construct(ImageUploadService $imageUploadService){
        $this->imageUploadService = $imageUploadService;
    }

    public function all(){
        try {
            return User::all();
        } catch (QueryException $e) {
            Log::error('Database error while retrieving customers', ['error' => $e->getMessage()]);
            throw new Exception('Database error occurred while retrieving customers.', 0, $e);
        } catch (\Exception $e) {
            Log::error('Failed to retrieve customers', ['error' => $e->getMessage()]);
            throw new Exception('Error retrieving customers.', 0, $e);
        }
    }

    public function store(CustomerRequest $request){
        return DB::transaction(function () use ($request) {
            try {
                $data = $request->validated();
                $data['password'] = Hash::make($data['password']);

                if ($request->hasFile('image')) {
                    $data['image'] = $this->imageUploadService->uploadImage($request->file('image'));
                }
                return User::create($data);
            } catch (QueryException $e) {
                Log::error('Database error while creating customer', [
                    'error' => $e->getMessage(),
                    'data' => $request->except('password')
                ]);
                throw new Exception('Database error occurred while storing customer.', 0, $e);
            } catch (\Exception $e) {
                Log::error('Failed to create customer', [
                    'error' => $e->getMessage(),
                    'data' => $request->except('password')
                ]);
                throw new Exception('Error storing customer.', 0, $e);
            }
        });
    }

    public function update(User $user, CustomerRequest $request){
        return DB::transaction(function () use ($user, $request) {
            try {
                $data = $request->validated();
                if ($request->hasFile('image')) {
                    $data['image'] = $this->imageUploadService->updateImage($request->file('image'), $user->image);
                }
                if (!empty($data['password'])) {
                    $data['password'] = Hash::make($data['password']);
                } else {
                    unset($data['password']);
                }
                $user->update($data);
                return $user->refresh();
            } catch (QueryException $e) {
                Log::error('Database error while updating customer', [
                    'error' => $e->getMessage(),
                    'data' => $request->except('password')
                ]);
                throw new Exception('Database error occurred while updating customer.', 0, $e);
            } catch (\Exception $e) {
                Log::error('Failed to update customer', [
                    'error' => $e->getMessage(),
                    'data' => $request->except('password')
                ]);
                throw new Exception('Error updating customer.', 0, $e);
            }
        });
    }

    public function delete(User $user){
        return DB::transaction(function () use ($user) {
            try {
                if ($user->image) {
                    $this->imageUploadService->deleteImage($user->image);
                }
                $user->delete();
            } catch (QueryException $e) {
                Log::error('Database error while deleting customer', ['error' => $e->getMessage()]);
                throw new Exception('Database error occurred while deleting customer.', 0, $e);
            } catch (\Exception $e) {
                Log::error('Failed to delete customer', ['error' => $e->getMessage()]);
                throw new Exception('Error deleting customer.', 0, $e);
            }
        });
    }

    public function find(int $id){
        try {
            return User::findOrFail($id);
        } catch (QueryException $e) {
            Log::error('Database error while finding customer', [
                'error' => $e->getMessage(),
                'user_id' => $id
            ]);
            throw new Exception('Database error occurred while retrieving customer with ID ' . $id, 0, $e);
        } catch (\Exception $e) {
            Log::error('Failed to find customer', [
                'error' => $e->getMessage(),
                'user_id' => $id
            ]);
            throw new Exception('Error retrieving customer with ID ' . $id, 0, $e);
        }
    }
}