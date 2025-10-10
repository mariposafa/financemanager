<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Finance Manager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow-x: hidden;
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 50%, #7e8ba3 100%);
            min-height: 100vh;
            position: relative;
        }

        .rain-container {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: 1;
            pointer-events: none;
        }

        .rain {
            position: absolute;
            width: 2px;
            height: 60px;
            background: linear-gradient(transparent, rgba(255, 255, 255, 0.3));
            animation: fall linear infinite;
        }

        @keyframes fall {
            to { transform: translateY(100vh); }
        }

        .cityscape {
            position: fixed;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 40%;
            z-index: 2;
            pointer-events: none;
        }

        .building {
            position: absolute;
            bottom: 0;
            background: rgba(30, 40, 60, 0.8);
            box-shadow: inset 0 0 20px rgba(0, 0, 0, 0.3);
        }

        .building::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: 
                repeating-linear-gradient(0deg, transparent, transparent 35px, rgba(100, 120, 150, 0.3) 35px, rgba(100, 120, 150, 0.3) 40px),
                repeating-linear-gradient(90deg, transparent, transparent 30px, rgba(100, 120, 150, 0.3) 30px, rgba(100, 120, 150, 0.3) 35px);
        }

        .window {
            position: absolute;
            width: 8px;
            height: 10px;
            background: rgba(255, 200, 100, 0.6);
            animation: flicker 3s infinite;
        }

        @keyframes flicker {
            0%, 100% { opacity: 0.8; }
            50% { opacity: 0.3; }
        }

        .container { position: relative; z-index: 10; }

        .card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border: none;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        }

        .feature-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 20px;
            font-size: 0.85rem;
            margin: 5px;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        }

        .feature-icon {
            width: 20px;
            height: 20px;
            fill: white;
        }

        .features-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin: 20px 0;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            padding: 15px;
            border-radius: 12px;
            font-weight: 600;
            transition: transform 0.3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
        }

        h2 {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: 700;
            font-size: 2.2rem;
        }

        .feature-highlight {
            text-align: center;
            padding: 15px;
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
            border-radius: 15px;
            margin-bottom: 20px;
        }

        .feature-highlight h6 {
            color: #667eea;
            font-weight: 600;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <div class="rain-container" id="rainContainer"></div>
    
    <div class="cityscape">
        <div class="building" style="left: 5%; width: 80px; height: 200px;"></div>
        <div class="building" style="left: 12%; width: 100px; height: 280px;"></div>
        <div class="building" style="left: 22%; width: 90px; height: 220px;"></div>
        <div class="building" style="left: 32%; width: 110px; height: 300px;"></div>
        <div class="building" style="left: 44%; width: 95px; height: 250px;"></div>
        <div class="building" style="left: 55%; width: 120px; height: 320px;"></div>
        <div class="building" style="left: 68%; width: 85px; height: 240px;"></div>
        <div class="building" style="left: 78%; width: 100px; height: 270px;"></div>
        <div class="building" style="left: 88%; width: 90px; height: 210px;"></div>
    </div>

    <div class="container">
        <div class="row justify-content-center mt-5">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-body p-5">
                        <h2 class="text-center mb-2">Finance Manager</h2>
                        
                        <div class="feature-highlight">
                            <h6>Your Complete Financial Command Center</h6>
                            <div class="features-grid">
                                <div class="feature-badge">
                                    <svg class="feature-icon" viewBox="0 0 24 24"><path d="M12 2L2 7v10c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V7l-10-5z"/></svg>
                                    Secure
                                </div>
                                <div class="feature-badge">
                                    <svg class="feature-icon" viewBox="0 0 24 24"><path d="M13 2.05v2.02c3.95.49 7 3.85 7 7.93s-3.05 7.44-7 7.93v2.02c5.05-.5 9-4.76 9-9.95s-3.95-9.45-9-9.95z"/></svg>
                                    Real-time
                                </div>
                                <div class="feature-badge">
                                    <svg class="feature-icon" viewBox="0 0 24 24"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V5h14v14z"/></svg>
                                    Analytics
                                </div>
                                <div class="feature-badge">
                                    <svg class="feature-icon" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
                                    Easy
                                </div>
                            </div>
                        </div>
                        
                        @if(session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif

                        <a href="{{ route('google.redirect') }}" class="btn btn-primary btn-lg w-100 mb-3">
                            <i class="bi bi-google"></i> Sign in with Google
                        </a>

                        <hr>

                        <h6 class="mb-3">Request Access</h6>
                        
                        <button class="btn btn-outline-secondary w-100 mb-2" data-bs-toggle="modal" data-bs-target="#requestAdminModal">
                            Request Admin Role
                        </button>

                        <button class="btn btn-outline-secondary w-100 mb-3" data-bs-toggle="modal" data-bs-target="#requestUserModal">
                            Request User/Client Role
                        </button>

                        <h6 class="mb-2">Contact Superadmin</h6>
                        @foreach($superadmins as $admin)
                            <a href="mailto:{{ $admin->email }}" class="btn btn-outline-info w-100 mb-2">
                                {{ $admin->email }}
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Request Admin Modal -->
    <div class="modal fade" id="requestAdminModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('request.role') }}" method="POST">
                    @csrf
                    <input type="hidden" name="requested_role" value="admin">
                    <div class="modal-header">
                        <h5 class="modal-title">Request Admin Role</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Submit Request</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Request User Modal -->
    <div class="modal fade" id="requestUserModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('request.role') }}" method="POST">
                    @csrf
                    <input type="hidden" name="requested_role" value="user">
                    <div class="modal-header">
                        <h5 class="modal-title">Request User/Client Role</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Submit Request</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @if(session('error'))
        <!-- Modal -->
        <div class="modal fade" id="errorModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header bg-warning">
                        <h5 class="modal-title">Access Required</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p>{{ session('error') }}</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                var errorModal = new bootstrap.Modal(document.getElementById('errorModal'));
                errorModal.show();
            });
        </script>
    @endif

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Rain effect
        const rainContainer = document.getElementById('rainContainer');
        for (let i = 0; i < 100; i++) {
            const rain = document.createElement('div');
            rain.className = 'rain';
            rain.style.left = Math.random() * 100 + '%';
            rain.style.animationDuration = Math.random() * 0.5 + 0.5 + 's';
            rain.style.animationDelay = Math.random() * 2 + 's';
            rainContainer.appendChild(rain);
        }

        // Building windows
        document.querySelectorAll('.building').forEach(building => {
            const width = parseInt(building.style.width);
            const height = parseInt(building.style.height);
            const cols = Math.floor(width / 15);
            const rows = Math.floor(height / 20);
            
            for (let i = 0; i < cols * rows; i++) {
                if (Math.random() > 0.3) {
                    const window = document.createElement('div');
                    window.className = 'window';
                    const col = i % cols;
                    const row = Math.floor(i / cols);
                    window.style.left = col * 15 + 5 + 'px';
                    window.style.top = row * 20 + 10 + 'px';
                    window.style.animationDelay = Math.random() * 3 + 's';
                    building.appendChild(window);
                }
            }
        });
    </script>
</body>
</html>