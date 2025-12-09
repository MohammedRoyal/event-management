<div class="mb-4">
                        <label for="client-image" class="form-label fw-bold">Bulk Client Upload</label>
                        <input class="form-control" type="file" id="client-image" name="client_upload" accept=".csv,.xls,.xlsx">
                        <small class="form-text text-muted">Upload a CSV, XLS, or XLSX file containing client details.</small>
                        @error('client_upload')
                                <div style="color:red;">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="text-end">
                        <button type="submit" class="btn btn-create btn-lg text-white px-5 shadow">
                            <i class="bi bi-save me-2"></i> Save Client
                        </button>
                     </div>