<?php

namespace App\Repositories;
use App\Interfaces\ResidentRepositoryInterface;
use App\Models\Resident;
use App\Models\User;

class ResidentRepository implements ResidentRepositoryInterface
{
    public function getAllResidents()
    {
        // Implementation to get all residents
        return Resident::all();
    }

    public function findResidentById(int $id)
    {
        // Implementation to find a resident by ID
        return Resident::where('id', $id)->first();
    }

    public function createResident(array $data)
    {
        // Implementation to create a new resident (ini relasi ya)
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => bcrypt($data['password'])
        ]);

        $user->assignRole('resident');

        return $user->resident()->create($data);
     
    }

    public function updateResident(array $data, int $id)
    {
        // Implementation to update a resident
        $resident = $this->findResidentById($id);
        // return Resident::where('id', $id)->update($data);

        //fungsti tambahan update 
        $resident->user->update([
            'name' => $data['name'],
            'password' => isset($data['password']) ? bcrypt($data['password']) : $resident->user->password, //kondisi pake password lama atau ganti
        ]);

        return $resident->update($data);
    }

    public function deleteResident(int $id)
    {
        // Implementation to delete a resident
        $resident = $this->findResidentById($id);
        //tambahan karena ada hubungan relasi ke user ini sama ketika update dan create
        $resident->user->delete();
        
        return $resident->delete();
        // return Resident::where('id', $id)->delete();
    }
}