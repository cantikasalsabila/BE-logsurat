<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SuratMasuk;
use Illuminate\Support\Facades\Validator;

class SuratMasukController extends Controller
{
    private function normalizeJenisSurat($id_jenissurat)
    {
        if (in_array($id_jenissurat, [11, 12])) {
            return [11, 12];
        }
        return [$id_jenissurat];
    }

    // private function getNextNomorUrut ($id_departement, $id_jenissurat, $tahun){
    //     $jenisIds = $this->normalizeJenisSurat($id_jenissurat);
    //     $surat = SuratMasuk::where('id_departement', $id_departement)
    //                             ->wehreIn ('id_jenissurat',$jenisIds)
    //                                 ->whereYear('tanggal_surat', $tahun)
    //                                 ->max('nomor');

    //         return $maxNumber ? $maxNumber + 1 : 1;
                
    // }

    private function getLastNumber($id_departement, $id_jenissurat, $tahun)
    {
        $jenisIds = $this->normalizeJenisSurat($id_jenissurat);
        $surats = SuratMasuk::where('id_departement', $id_departement)
                          ->whereIn('id_jenissurat', $jenisIds)
                          ->whereYear('tanggal_surat', $tahun)
                          ->get();

        if ($surats->isEmpty()) {
            return 0;
        }

        $maxNumber = 0;

        foreach ($surats as $surat) {
            if ($surat->nomor_surat) {
                $parts = explode('/', $surat->nomor_surat);

                if (!empty($parts)) {
                    if (in_array($id_jenissurat, [11, 12]) && strpos($parts[0], 'GAM-') === 0) {
                        $number = intval(end($parts));
                        if ($number > $maxNumber) {
                            $maxNumber = $number;
                        }
                    }
                    elseif ($id_jenissurat == 1) {
                        $firstPart = $parts[0];
                        $beforeDot = explode('.', $firstPart)[0];
                        $number = intval($beforeDot);
                        if ($number > $maxNumber) {
                            $maxNumber = $number;
                        }
                    }
                    else {
                        $firstPart = $parts[0];
                        $number = intval($firstPart);
                        if ($number > $maxNumber) {
                            $maxNumber = $number;
                        }
                    }
                }
            }
        }

        return $maxNumber;
    }

    public function index(Request $request)
    {
        $query = SuratMasuk::with(['departement', 'jenissurat']);

        if ($request->has('id_departement')) {
            $query->where('id_departement', $request->id_departement);
        }

        if ($request->has('id_jenissurat')) {
            $jenisIds = $this->normalizeJenisSurat($request->id_jenissurat);
            $query->whereIn('id_jenissurat', $jenisIds);
        }

        if ($request->has('tahun')) {
            $query->whereYear('tanggal_surat', $request->tahun);
        }

        return $query->orderBy('created_at', 'desc')->get();
    }


    public function store(Request $request)
    {
        $id_jenissurat = $request->input('id_jenissurat');

        if (!$id_jenissurat) {
            return response()->json([
                'success' => false,
                'message' => 'Id jenis surat wajib diisi.',
            ], 400);
        }

        $baseRules = [
            'tanggal_surat' => 'required|date',
            'id_departement' => 'required|exists:departement,id_departement',
            'id_jenissurat' => 'required|exists:jenissurat,id_jenissurat',
            'file' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240',
            'nomor_surat' => 'nullable|string|max:255',
        ];

        $isPOWO = in_array($request->id_jenissurat, [11, 12]);
        $isSertif = in_array($request->id_jenissurat, [9]);
        $isLetterIn = in_array($request->id_jenissurat, [4]);
        $isSuratKuasa= in_array ($request->id_jenissurat, [1]);

        if ($isPOWO) {
            $baseRules = array_merge($baseRules, [
                'perihal' => 'required',
                'pengirim' => 'required',
                'penerima' => 'required',
                'tujuan'=> 'required',
            ]);
        } elseif ($isSertif) {
            $baseRules = array_merge($baseRules, [
                'perihal' => 'nullable',
                'penerima' => 'required',
                'pengirim' => 'required',
                'tujuan'=> 'required',
            ]);
        } elseif ($isSuratKuasa){
            $baseRules = array_merge($baseRules, [
                'perihal' => 'required',
                'pengirim' => 'required',
                'penerima' => 'required',
                'tujuan' => 'nullable',
            ]);

        }else {
            $baseRules = array_merge($baseRules, [
                'perihal' => 'required',
                'tujuan' => 'required',
                'pengirim' => 'required',
                'penerima' => 'required',
            ]);
        }

        $validator = Validator::make($request->all(), $baseRules);

        if ($validator->fails()) {
            return response()->json([
                'error' => 'Gagal tambah surat',
                'message' => $validator->errors()
            ], 422);
        }

        $departemen = \App\Models\Departement::find($request->id_departement);
        $jenisSurat = \App\Models\JenisSurat::find($request->id_jenissurat);

        if (!$departemen || !$jenisSurat) {
            return response()->json(['error' => 'Departemen atau Jenis Surat tidak ditemukan'], 404);
        }

        $kodeDept = strtoupper($departemen->kode ?? 'DEPT');
        $kodeJenis = strtoupper($jenisSurat->kode);

        $isLetterInType = in_array($request->id_jenissurat, [4]);

        if ($isLetterInType) {
            if (empty($request->nomor_surat)) {
                return response()->json([
                    'error' => 'Nomor surat harus diisi untuk Letter In'
                ], 422);
            }
            $nomorSurat = $request->nomor_surat;
        } else {
            $tahunSurat = date('Y', strtotime($request->tanggal_surat));
            // $nomorUrut = $this->getNextNomorUrut($request->id_departement, $request->id_jenissurat, $tahunSurat);
            $bulanSurat = date('m', strtotime($request->tanggal_surat));
            
            $lastNumber = $this->getLastNumber($request->id_departement, $request->id_jenissurat, $tahunSurat);
            $nextNumber = $lastNumber + 1;
            $nomor = str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

            $pt = "GAM";

            $bulan = [
                1=>"I",2=>"II",3=>"III",4=>"IV",5=>"V",6=>"VI",
                7=>"VII",8=>"VIII",9=>"IX",10=>"X",11=>"XI",12=>"XII"
            ];
            $bulanRomawi = $bulan[intval($bulanSurat)];

            if ($request->id_jenissurat == 1) {
                $nomorSurat = "$nomor.$kodeJenis/$pt-$kodeDept/$bulanRomawi/$tahunSurat";
            } elseif (in_array($request->id_jenissurat, [11, 12])) {
                $nomorSurat = "$pt-$kodeJenis/$tahunSurat/$kodeDept/$bulanRomawi/$nomor";
            } else {
                $nomorSurat = "$nomor/$pt-$kodeDept/$kodeJenis/$bulanRomawi/$tahunSurat";
            }
        }

        $fileName = null;
        if ($request->hasFile('file')) {
            $file = $request->file('file');

            $uploadPath = public_path('uploads');
            if (!file_exists($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }

            $fileName = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $file->getClientOriginalName());

            try {
                $file->move($uploadPath, $fileName);
            } catch (\Exception $e) {
                return response()->json([
                    'error' => 'Gagal upload file',
                    'message' => $e->getMessage()
                ], 500);
            }
        }

        try {
            $suratData = [
                // 'nomor'=> $nomorUrut,
                'nomor_surat' => $nomorSurat,
                'tanggal_surat' => $request->tanggal_surat,
                'id_departement' => $request->id_departement,
                'id_jenissurat' => $request->id_jenissurat,
                'keterangan' => $request->keterangan,
                'file' => $fileName,
            ];

            if ($isPOWO) {
                $suratData['perihal'] = $request->perihal;
                $suratData['pengirim'] = $request->pengirim;
                $suratData['penerima'] = $request->penerima;
                $suratData['tujuan'] = $request->tujuan;
            } elseif ($isSertif) {
                $suratData['penerima'] = $request->penerima;
                $suratData['pengirim'] = $request->pengirim;
                $suratData['tujuan'] = $request->tujuan;
            } elseif ($isSuratKuasa){
                $suratData ['perihal'] = $request->perihal;
                $suratData ['pengirim'] = $request->pengirim;
                $suratData ['penerima'] = $request->penerima; 
            } else {
                $suratData['perihal'] = $request->perihal;
                $suratData['tujuan'] = $request->tujuan;
                $suratData['pengirim'] = $request->pengirim;
                $suratData['penerima'] = $request->penerima;
            }

            $surat = SuratMasuk::create($suratData);
            
            if($surat) {
                return response()->json([
                    'success' => true,
                    'message' => 'Surat berhasil ditambahkan',
                    'data' => $surat
                ], 201);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Surat gagal ditambahkan',
                ], 500);
            }

        } catch (\Exception $e) {
            if ($fileName && file_exists(public_path('uploads/' . $fileName))) {
                unlink(public_path('uploads/' . $fileName));
            }

            return response()->json([
                'error' => 'Gagal menyimpan surat',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function show($id)
    {
        return SuratMasuk::with(['departement', 'jenissurat'])->findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $surat = SuratMasuk::findOrFail($id);
        
        \Log::info('=== UPDATE REQUEST DEBUG ===', [
            'id' => $id,
            'deleteFile' => $request->input('deleteFile'),
            'hasNewFile' => $request->hasFile('file'),
            'currentFile' => $surat->file,
            'all_inputs' => $request->all()
        ]);
        
        $baseRules = [
            'tanggal_surat' => 'required|date',
            'perihal' => 'required',
            'file' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240' 
        ];

        $isPOWO = in_array($surat->id_jenissurat, [11, 12]);
        $isSertif = in_array($surat->id_jenissurat, [9]);
        $isSuratKuasa = in_array($surat->id_jenissurat, [1]);

        if ($isPOWO) {
            $request->validate(array_merge($baseRules, [
                'pengirim' => 'required',  
                'penerima' => 'required', 
            ]));
        } elseif ($isSertif) {
            $request->validate(array_merge($baseRules, [
                'pengirim' => 'required',  
                'tujuan' => 'required',    
                'penerima' => 'required',  
            ]));
        } elseif ($isSuratKuasa) {
            $request->validate(array_merge($baseRules, [
                'perihal' => 'required',
                'pengirim' => 'required',
                'penerima' => 'required',
                
            ]));
        } else {
            $request->validate(array_merge($baseRules, [
                'tujuan' => 'required',
                'pengirim' => 'required',
                'penerima' => 'required',
            ]));
        }

        $updateData = [
            'tanggal_surat' => $request->tanggal_surat,
            'perihal' => $request->perihal,
            'keterangan' => $request->keterangan,
        ];

        if ($isPOWO) {
            $updateData['pengirim'] = $request->pengirim;  
            $updateData['penerima'] = $request->penerima;  
            $updateData['tujuan'] = $request->tujuan ?? null;   
        } elseif ($isSertif) {
            $updateData['pengirim'] = $request->pengirim;  
            $updateData['tujuan'] = $request->tujuan;     
            $updateData['penerima'] = $request->penerima;  
        } elseif ($isSuratKuasa) {
             $updateData['perihal'] = $request->perihal;
            $updateData['pengirim'] = $request->pengirim;
            $updateData['penerima'] = $request->penerima;
           
        }else {
            $updateData['tujuan'] = $request->tujuan;
            $updateData['pengirim'] = $request->pengirim;
            $updateData['penerima'] = $request->penerima;
        }

        if ($request->input('deleteFile') === 'true' && !$request->hasFile('file')) {
            \Log::info('User wants to delete file without replacement');
            
            if ($surat->file) {
                $filePath = public_path('uploads/' . $surat->file);
                
                if (file_exists($filePath)) {
                    try {
                        unlink($filePath);
                        \Log::info('✅ File deleted successfully', ['file' => $surat->file]);
                    } catch (\Exception $e) {
                        \Log::error('❌ Failed to delete file', ['error' => $e->getMessage()]);
                    }
                } else {
                    \Log::warning('⚠️ File not found', ['path' => $filePath]);
                }
                
                $updateData['file'] = null;
                \Log::info('File field set to null in update data');
            }
        }
        
        if ($request->hasFile('file')) {
            \Log::info('New file upload detected');
            
            $file = $request->file('file');
            $uploadPath = public_path('uploads');
            
            if (!file_exists($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }

            if ($surat->file) {
                $oldFilePath = public_path('uploads/' . $surat->file);
                
                if (file_exists($oldFilePath)) {
                    try {
                        unlink($oldFilePath);
                        \Log::info('✅ Old file deleted before new upload', ['file' => $surat->file]);
                    } catch (\Exception $e) {
                        \Log::warning('⚠️ Failed to delete old file', ['error' => $e->getMessage()]);
                    }
                }
            }

            $fileName = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $file->getClientOriginalName());
            
            try {
                $file->move($uploadPath, $fileName);
                $updateData['file'] = $fileName;
                \Log::info('✅ New file uploaded successfully', ['file' => $fileName]);
            } catch (\Exception $e) {
                \Log::error('❌ Failed to upload new file', ['error' => $e->getMessage()]);
                
                return response()->json([
                    'error' => 'Gagal upload file',
                    'message' => $e->getMessage()
                ], 500);
            }
        }
        
        \Log::info('Updating surat with data', ['updateData' => $updateData]);
        $surat->update($updateData);
        
        $surat = $surat->fresh();
        
        \Log::info('✅ Surat updated successfully', [
            'id' => $surat->id,
            'file' => $surat->file
        ]);
        
        return response()->json([
            'success' => true,
            'message' => 'Surat berhasil diupdate',
            'data' => $surat
        ]);
    }

    public function destroy($id)
    {
        $surat = SuratMasuk::findOrFail($id);

        if ($surat->file && file_exists(public_path('uploads/' . $surat->file))) {
            unlink(public_path('uploads/' . $surat->file));
        }

        $surat->delete();

        return response()->json(['message' => 'Surat berhasil dihapus']);
    }

    public function nomorTerbaru(Request $request)
    {
        $request->validate([
            'tanggal_surat' => 'required|date',
            'id_departement' => 'required|exists:departement,id_departement',
            'id_jenissurat' => 'required|exists:jenissurat,id_jenissurat',
        ]);

        $idDept = $request->id_departement;
        $idJenis = $request->id_jenissurat;
        $tanggalSurat = $request->tanggal_surat;
        
        $isLetterInType = in_array($request->id_jenissurat, [4]);

       if ($isLetterInType) {
            return response()->json([
                'nomor_surat' => 'MANUAL_INPUT',
                'is_manual' => true,
                'message' => 'Nomor surat Letter In diisi manual'
            ]);
        }


        $departemen = \App\Models\Departement::find($idDept);
        $jenisSurat = \App\Models\JenisSurat::find($idJenis);

        if (!$departemen || !$jenisSurat) {
            return response()->json(['error' => 'Data tidak ditemukan'], 404);
        }

        $kodeDept = strtoupper($departemen->kode ?? 'DEPT');
        $kodeJenis = strtoupper($jenisSurat->kode);

        $tahunSurat = date('Y', strtotime($tanggalSurat));
        // $nomorUrut = $this->getNextNomorUrut($request->id_departement, $request->id_jenissurat, $tahunSurat);
        $bulanSurat = date('m', strtotime($tanggalSurat));

        $lastNumber = $this->getLastNumber($idDept, $idJenis, $tahunSurat);
        $nextNumber = $lastNumber + 1;
        $nomor = str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

        $pt = "GAM";

        $bulan = [
            1=>"I",2=>"II",3=>"III",4=>"IV",5=>"V",6=>"VI",
            7=>"VII",8=>"VIII",9=>"IX",10=>"X",11=>"XI",12=>"XII"
        ];
        $bulanRomawi = $bulan[intval($bulanSurat)];

        if ($idJenis == 1) {
            $nomorSurat = "$nomor.$kodeJenis/$pt-$kodeDept/$bulanRomawi/$tahunSurat";
        } elseif (in_array($idJenis, [11, 12])) {
            $nomorSurat = "$pt-$kodeJenis/$tahunSurat/$kodeDept/$bulanRomawi/$nomor";
        } else {
            $nomorSurat = "$nomor/$pt-$kodeDept/$kodeJenis/$bulanRomawi/$tahunSurat";
        }

        return response()->json([
            'nomor_surat' => $nomorSurat,
            // 'nomor'=> $nomorUrut,
            
            'nomor_urut' => $nextNumber,
            'tahun' => $tahunSurat,
            'is_manual' => false
        ]);
    }
}