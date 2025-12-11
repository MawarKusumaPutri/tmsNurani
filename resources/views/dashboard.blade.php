<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - MTS NURUL AIMAN TANJUNGSARI</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 2rem;
        }
        
        .header {
            background: white;
            padding: 1.5rem 2rem;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .header-left {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .mosque-icon {
            width: 50px;
            height: 50px;
            background: #7dd3fc;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .school-info h1 {
            font-size: 1.5rem;
            color: #1f2937;
            margin-bottom: 0.25rem;
        }
        
        .school-info p {
            color: #6b7280;
            font-size: 0.9rem;
        }
        
        .logout-btn {
            background: #ef4444;
            color: white;
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: background 0.3s;
        }
        
        .logout-btn:hover {
            background: #dc2626;
        }
        
        .dashboard-content {
            background: white;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        
        .dashboard-title {
            font-size: 2rem;
            color: #1f2937;
            margin-bottom: 1rem;
        }
        
        .photos-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }
        
        .photo-card {
            background: #f9fafb;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            transition: transform 0.3s, box-shadow 0.3s;
            cursor: pointer;
        }
        
        .photo-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 16px rgba(0,0,0,0.2);
        }
        
        .photo-image {
            width: 100%;
            height: 350px;
            object-fit: cover;
            display: block;
            background: #e5e7eb;
        }
        
        .photo-image:hover {
            opacity: 0.9;
        }
        
        .photo-info {
            padding: 1rem;
        }
        
        .photo-name {
            font-size: 0.9rem;
            color: #6b7280;
            word-break: break-all;
        }
        
        .no-photos {
            text-align: center;
            padding: 3rem;
            color: #6b7280;
        }
        
        .no-photos svg {
            width: 80px;
            height: 80px;
            margin-bottom: 1rem;
            opacity: 0.5;
        }
        
        @media (max-width: 768px) {
            .photos-grid {
                grid-template-columns: 1fr;
            }
            
            .header {
                flex-direction: column;
                gap: 1rem;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="header-left">
            <div class="mosque-icon">
                <svg width="30" height="30" viewBox="0 0 24 24" fill="white" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 2L2 7v2h1v11h2v-9h14v9h2V9h1V7L12 2zm0 2.18L19.82 9H4.18L12 4.18zM5 11h14v9H5v-9z"/>
                    <circle cx="12" cy="7" r="1" fill="white"/>
                </svg>
            </div>
            <div class="school-info">
                <h1>MTS NURUL AIMAN</h1>
                <p>TANJUNGSARI</p>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout-btn">Logout</button>
        </form>
    </div>
    
    <div class="dashboard-content">
        <h2 class="dashboard-title">Galeri Foto MTS</h2>
        
        @if(count($photos) > 0)
            <p style="color: #6b7280; margin-bottom: 1rem;">Total {{ count($photos) }} foto ditemukan</p>
            <div class="photos-grid">
                @foreach($photos as $photo)
                    <div class="photo-card" onclick="openImageModal('{{ $photo['url'] }}', '{{ $photo['name'] }}')">
                        <img src="{{ $photo['url'] }}" alt="{{ $photo['name'] }}" class="photo-image" loading="lazy" onerror="this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%22300%22 height=%22300%22%3E%3Crect fill=%22%23e5e7eb%22 width=%22300%22 height=%22300%22/%3E%3Ctext fill=%22%239ca3af%22 font-family=%22sans-serif%22 font-size=%2218%22 dy=%2210.5%22 font-weight=%22bold%22 x=%2250%25%22 y=%2250%25%22 text-anchor=%22middle%22%3EGambar tidak dapat dimuat%3C/text%3E%3C/svg%3E'">
                        <div class="photo-info">
                            <p class="photo-name">{{ $photo['name'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="no-photos">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                    <circle cx="8.5" cy="8.5" r="1.5"></circle>
                    <polyline points="21 15 16 10 5 21"></polyline>
                </svg>
                <p>Tidak ada foto yang ditemukan</p>
            </div>
        @endif
    </div>
    
    <!-- Image Modal -->
    <div id="imageModal" style="display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.9); cursor: pointer;" onclick="closeImageModal()">
        <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); max-width: 90%; max-height: 90%;">
            <img id="modalImage" src="" alt="" style="max-width: 100%; max-height: 90vh; border-radius: 8px;">
            <p id="modalCaption" style="color: white; text-align: center; margin-top: 1rem; font-size: 1rem;"></p>
        </div>
        <span style="position: absolute; top: 20px; right: 35px; color: #f1f1f1; font-size: 40px; font-weight: bold; cursor: pointer;">&times;</span>
    </div>
    
    <script>
        function openImageModal(imageUrl, imageName) {
            const modal = document.getElementById('imageModal');
            const modalImg = document.getElementById('modalImage');
            const captionText = document.getElementById('modalCaption');
            
            modal.style.display = 'block';
            modalImg.src = imageUrl;
            captionText.textContent = imageName;
        }
        
        function closeImageModal() {
            document.getElementById('imageModal').style.display = 'none';
        }
        
        // Close modal on ESC key
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeImageModal();
            }
        });
    </script>
</body>
</html>

