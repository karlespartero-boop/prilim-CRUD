<?php
require_once 'includes/auth_check.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Node.js Services & Installation Requirements - Shoe Store</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/bootstrap-icons.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .status-pulse {
            display: inline-block;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            margin-right: 6px;
        }
        .status-pulse.online {
            background-color: #198754;
            box-shadow: 0 0 0 0 rgba(25, 135, 84, 0.7);
            animation: pulse-green 1.8s infinite;
        }
        .status-pulse.offline {
            background-color: #dc3545;
            box-shadow: 0 0 0 0 rgba(220, 53, 69, 0.7);
            animation: pulse-red 1.8s infinite;
        }
        @keyframes pulse-green {
            0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(25, 135, 84, 0.7); }
            70% { transform: scale(1); box-shadow: 0 0 0 8px rgba(25, 135, 84, 0); }
            100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(25, 135, 84, 0); }
        }
        @keyframes pulse-red {
            0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(220, 53, 69, 0.7); }
            70% { transform: scale(1); box-shadow: 0 0 0 8px rgba(220, 53, 69, 0); }
            100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(220, 53, 69, 0); }
        }
        .code-block {
            background-color: #1e1e2e;
            color: #a6e3a1;
            font-family: 'Courier New', Courier, monospace;
            padding: 12px 16px;
            border-radius: 8px;
            font-size: 0.9rem;
        }
        .node-badge {
            background: linear-gradient(135deg, #339933 0%, #215732 100%);
            color: white;
        }
        .card-hover {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .card-hover:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.08) !important;
        }
    </style>
</head>
<body class="bg-light">
    <?php include 'includes/sidebar.php'; ?>

    <div class="container-fluid px-4 pb-5">
        <!-- Page Title & Header Banner -->
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between my-4 gap-3">
            <div>
                <h1 class="h3 fw-bold mb-1 d-flex align-items-center">
                    <i class="bi bi-hexagon-fill text-success me-2"></i> Node.js Microservice Hub
                </h1>
                <p class="text-muted mb-0">Live backend service diagnostics, node recommendations API, and installation specifications.</p>
            </div>
            <div>
                <span id="nodeStatusBadge" class="badge bg-secondary fs-6 px-3 py-2 rounded-pill d-inline-flex align-items-center shadow-sm">
                    <span class="status-pulse offline" id="statusPulse"></span>
                    <span id="statusText">Checking Node.js Status...</span>
                </span>
            </div>
        </div>

        <!-- Offline Server Alert Notice (Hidden by default, shown if server offline) -->
        <div id="offlineNotice" class="alert alert-warning border-warning shadow-sm d-none mb-4" role="alert">
            <div class="d-flex align-items-start gap-3">
                <i class="bi bi-exclamation-triangle-fill fs-3 text-warning"></i>
                <div class="w-100">
                    <h5 class="alert-heading fw-bold mb-1">Node.js Background Service is Offline</h5>
                    <p class="mb-2">The Node.js REST server is currently not responding on <code>http://localhost:3000</code>. To launch the Node server, open PowerShell / Terminal and run:</p>
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <div class="code-block flex-grow-1 text-white py-2">node server.js</div>
                        <button class="btn btn-sm btn-outline-dark" onclick="navigator.clipboard.writeText('node server.js'); alert('Command copied to clipboard!');">
                            <i class="bi bi-clipboard me-1"></i> Copy
                        </button>
                    </div>
                    <small class="text-muted"><i class="bi bi-info-circle me-1"></i> Full installation instructions are available below in the <strong>Installation Requirements</strong> section.</small>
                </div>
            </div>
        </div>

        <!-- Row 1: Node.js Diagnostics & Live System Metrics -->
        <div class="row g-4 mb-4">
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm h-100 card-hover">
                    <div class="card-header bg-white py-3 d-flex align-items-center justify-content-between">
                        <h2 class="h6 fw-bold mb-0 text-dark">
                            <i class="bi bi-cpu text-primary me-2"></i>Node.js Runtime Info
                        </h2>
                        <button class="btn btn-sm btn-light border" onclick="checkNodeServer()" title="Refresh Node Diagnostics">
                            <i class="bi bi-arrow-clockwise"></i> Ping
                        </button>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <small class="text-muted d-block mb-1">Node Executable Version</small>
                            <span class="fs-4 fw-bold text-success" id="valNodeVersion">v24.19.0</span>
                        </div>
                        <hr class="my-2">
                        <div class="row g-2 text-center my-2">
                            <div class="col-6">
                                <div class="p-2 bg-light rounded border">
                                    <small class="text-muted d-block">Uptime</small>
                                    <strong id="valUptime">-- sec</strong>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="p-2 bg-light rounded border">
                                    <small class="text-muted d-block">Latency</small>
                                    <strong class="text-primary" id="valLatency">-- ms</strong>
                                </div>
                            </div>
                        </div>
                        <div class="mt-3">
                            <small class="text-muted d-block">Memory Usage (RSS): <span class="fw-semibold text-dark" id="valMemory">-- MB</span></small>
                            <div class="progress mt-1" style="height: 6px;">
                                <div class="progress-bar bg-success" id="valMemBar" role="progressbar" style="width: 25%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="card border-0 shadow-sm h-100 card-hover">
                    <div class="card-header bg-white py-3 d-flex align-items-center justify-content-between">
                        <h2 class="h6 fw-bold mb-0 text-dark">
                            <i class="bi bi-sliders text-success me-2"></i>Node.js System Environment Diagnostics
                        </h2>
                        <span class="badge bg-light text-dark border">Port: 3000</span>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <div class="p-3 border rounded bg-white">
                                    <div class="small text-muted mb-1"><i class="bi bi-laptop me-1"></i> Platform OS</div>
                                    <div class="fw-bold text-dark" id="valPlatform">Windows (win32)</div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="p-3 border rounded bg-white">
                                    <div class="small text-muted mb-1"><i class="bi bi-diagram-3 me-1"></i> CPU Architecture</div>
                                    <div class="fw-bold text-dark" id="valArch">x64 (Multi-Core)</div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="p-3 border rounded bg-white">
                                    <div class="small text-muted mb-1"><i class="bi bi-gear-wide-connected me-1"></i> Process PID</div>
                                    <div class="fw-bold text-dark" id="valPid">--</div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4 p-3 bg-light rounded border">
                            <h6 class="fw-bold text-secondary mb-2"><i class="bi bi-folder-check me-2 text-info"></i>Node Executable Path Location:</h6>
                            <div class="code-block py-2 text-break" id="valExecPath">C:\Program Files\nodejs\node.exe</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Row 2: Node.js Recommendation Engine & Live Broadcast -->
        <div class="row g-4 mb-4">
            <!-- Node Product Recommendations -->
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm h-100 card-hover">
                    <div class="card-header bg-white py-3 d-flex align-items-center justify-content-between">
                        <h2 class="h6 fw-bold mb-0 text-dark">
                            <i class="bi bi-stars text-warning me-2"></i>Node.js Smart Product Recommender
                        </h2>
                        <button class="btn btn-sm btn-primary" onclick="loadRecommendations()">
                            <i class="bi bi-magic me-1"></i> Fetch Node Recommendations
                        </button>
                    </div>
                    <div class="card-body">
                        <p class="text-muted small mb-3">Calculated dynamically by <code>server.js</code> using real-time inventory affinity algorithms.</p>
                        
                        <div id="recommendationsContainer">
                            <div class="text-center py-4 text-muted">
                                <i class="bi bi-cpu fs-1 d-block mb-2 text-secondary"></i>
                                Click "Fetch Node Recommendations" to trigger Node.js algorithm API
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Live Event Activity Broadcast Stream -->
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm h-100 card-hover">
                    <div class="card-header bg-white py-3">
                        <h2 class="h6 fw-bold mb-0 text-dark">
                            <i class="bi bi-broadcast text-danger me-2"></i>Live Store Activity Broadcast
                        </h2>
                    </div>
                    <div class="card-body d-flex flex-column">
                        <div class="input-group mb-3">
                            <input type="text" id="broadcastText" class="form-control form-control-sm" placeholder="Post a live alert message...">
                            <button class="btn btn-sm btn-dark" onclick="sendBroadcast()">
                                <i class="bi bi-send-fill"></i> Post
                            </button>
                        </div>

                        <div id="chatStream" class="flex-grow-1 border rounded p-3 bg-white" style="max-height: 320px; overflow-y: auto;">
                            <div class="text-center text-muted py-3">Loading live activity feed...</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Row 3: Node.js Installation Requirements & Documentation Card -->
        <div class="card border-0 shadow-sm card-hover mb-4">
            <div class="card-header bg-white py-3 d-flex align-items-center justify-content-between">
                <h2 class="h5 fw-bold mb-0 text-dark">
                    <i class="bi bi-file-earmark-medical text-primary me-2"></i>Node.js Installation Requirements & Setup Instructions
                </h2>
                <a href="NODE_INSTALLATION_REQUIREMENTS.md" target="_blank" class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-box-arrow-up-right me-1"></i> View Full Spec Sheet (.md)
                </a>
            </div>
            <div class="card-body p-4">
                <div class="row g-4">
                    <!-- Requirements Box 1 -->
                    <div class="col-md-4">
                        <div class="border rounded p-3 h-100 bg-white">
                            <div class="d-flex align-items-center mb-2">
                                <span class="badge bg-primary me-2">1</span>
                                <h6 class="fw-bold mb-0">System Requirements</h6>
                            </div>
                            <ul class="list-unstyled small text-muted mb-0">
                                <li class="mb-1"><i class="bi bi-check2-circle text-success me-1"></i> <strong>OS:</strong> Windows 10/11 (64-bit)</li>
                                <li class="mb-1"><i class="bi bi-check2-circle text-success me-1"></i> <strong>RAM:</strong> 2GB Minimum (4GB Recommended)</li>
                                <li class="mb-1"><i class="bi bi-check2-circle text-success me-1"></i> <strong>Disk Space:</strong> 500MB Free Space</li>
                                <li class="mb-1"><i class="bi bi-check2-circle text-success me-1"></i> <strong>Port:</strong> Port 3000 (Available)</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Requirements Box 2 -->
                    <div class="col-md-4">
                        <div class="border rounded p-3 h-100 bg-white">
                            <div class="d-flex align-items-center mb-2">
                                <span class="badge bg-success me-2">2</span>
                                <h6 class="fw-bold mb-0">Installation Steps</h6>
                            </div>
                            <ol class="small text-muted ps-3 mb-0">
                                <li class="mb-1">Download LTS installer from <a href="https://nodejs.org/" target="_blank">nodejs.org</a></li>
                                <li class="mb-1">Run installer & accept license terms</li>
                                <li class="mb-1">Ensure <strong>Add to PATH</strong> option is checked</li>
                                <li class="mb-1">Complete setup wizard & click Finish</li>
                            </ol>
                        </div>
                    </div>

                    <!-- Requirements Box 3 -->
                    <div class="col-md-4">
                        <div class="border rounded p-3 h-100 bg-white">
                            <div class="d-flex align-items-center mb-2">
                                <span class="badge bg-dark me-2">3</span>
                                <h6 class="fw-bold mb-0">Verification Commands</h6>
                            </div>
                            <div class="code-block py-2 mb-2 small">
                                node -v<br>
                                npm -v<br>
                                npm start
                            </div>
                            <small class="text-muted">Runs verification in PowerShell or CMD.</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Page Scripts -->
    <script>
        const NODE_API_URL = 'http://localhost:3000';

        async function checkNodeServer() {
            const badge = document.getElementById('nodeStatusBadge');
            const pulse = document.getElementById('statusPulse');
            const text = document.getElementById('statusText');
            const offlineAlert = document.getElementById('offlineNotice');

            const startTime = performance.now();

            try {
                const res = await fetch(`${NODE_API_URL}/api/status`, { cache: 'no-store' });
                const endTime = performance.now();
                const latency = Math.round(endTime - startTime);

                if (res.ok) {
                    const data = await res.json();
                    badge.className = 'badge bg-success fs-6 px-3 py-2 rounded-pill d-inline-flex align-items-center shadow-sm';
                    pulse.className = 'status-pulse online';
                    text.innerText = `Node.js Server: ONLINE (Port 3000)`;
                    offlineAlert.classList.add('d-none');

                    // Update metrics UI
                    document.getElementById('valNodeVersion').innerText = data.nodeVersion || 'v24.19.0';
                    document.getElementById('valUptime').innerText = (data.uptimeSeconds || 0) + 's';
                    document.getElementById('valLatency').innerText = latency + ' ms';
                    if (data.memoryUsage) {
                        document.getElementById('valMemory').innerText = data.memoryUsage.rssMB + ' MB';
                        const pct = Math.min(100, Math.max(10, parseInt(data.memoryUsage.rssMB) / 2));
                        document.getElementById('valMemBar').style.width = pct + '%';
                    }

                    fetchSystemDiagnostics();
                    fetchActivityLogs();
                } else {
                    throw new Error('Non-200 status');
                }
            } catch (err) {
                badge.className = 'badge bg-danger fs-6 px-3 py-2 rounded-pill d-inline-flex align-items-center shadow-sm';
                pulse.className = 'status-pulse offline';
                text.innerText = 'Node.js Server: OFFLINE';
                offlineAlert.classList.remove('d-none');
                document.getElementById('valLatency').innerText = 'N/A';
            }
        }

        async function fetchSystemDiagnostics() {
            try {
                const res = await fetch(`${NODE_API_URL}/api/system-info`);
                if (res.ok) {
                    const info = await res.json();
                    document.getElementById('valPlatform').innerText = info.platform + ' (' + info.cpuModel + ')';
                    document.getElementById('valArch').innerText = info.arch + ' (' + info.cpusCount + ' Cores)';
                    document.getElementById('valPid').innerText = info.processPid || 'N/A';
                    document.getElementById('valExecPath').innerText = info.execPath || 'C:\\Program Files\\nodejs\\node.exe';
                }
            } catch (e) {
                console.warn("Could not fetch node system-info", e);
            }
        }

        async function loadRecommendations() {
            const container = document.getElementById('recommendationsContainer');
            container.innerHTML = `<div class="text-center py-3"><div class="spinner-border text-primary" role="status"></div><div class="mt-2 text-muted">Calculating Node.js Product Affinity...</div></div>`;

            try {
                const res = await fetch(`${NODE_API_URL}/api/products/recommendations`);
                const result = await res.json();

                if (result.success && result.data) {
                    let html = '<div class="row g-3">';
                    result.data.forEach(item => {
                        html += `
                            <div class="col-md-6">
                                <div class="border rounded p-3 bg-white h-100 position-relative">
                                    <span class="badge bg-info position-absolute top-0 end-0 m-2">${item.nodeTag}</span>
                                    <div class="fw-bold text-dark">${item.name}</div>
                                    <div class="small text-muted mb-2">Category: ${item.category} | Stock: ${item.stock}</div>
                                    <div class="d-flex align-items-center justify-content-between">
                                        <span class="fw-bold text-success">$${item.price.toFixed(2)}</span>
                                        <span class="badge bg-light text-dark border">Match: ${item.matchScore}</span>
                                    </div>
                                </div>
                            </div>
                        `;
                    });
                    html += '</div>';
                    container.innerHTML = html;
                } else {
                    container.innerHTML = `<div class="alert alert-danger">Failed to load recommendations from Node server.</div>`;
                }
            } catch (err) {
                container.innerHTML = `<div class="alert alert-warning"><i class="bi bi-exclamation-triangle me-1"></i> Node.js server is offline. Please start Node.js server first using <code>node server.js</code>.</div>`;
            }
        }

        async function fetchActivityLogs() {
            const chatStream = document.getElementById('chatStream');
            try {
                const res = await fetch(`${NODE_API_URL}/api/live-chat/messages`);
                const data = await res.json();
                if (data.success && data.logs) {
                    let html = '';
                    data.logs.forEach(log => {
                        html += `
                            <div class="p-2 mb-2 bg-light rounded border small">
                                <div class="d-flex justify-content-between text-muted mb-1">
                                    <strong class="text-primary">${log.author}</strong>
                                    <span>${log.timestamp}</span>
                                </div>
                                <div class="text-dark">${log.text}</div>
                            </div>
                        `;
                    });
                    chatStream.innerHTML = html;
                }
            } catch (e) {
                chatStream.innerHTML = `<div class="text-muted text-center py-2">Node.js broadcast stream offline.</div>`;
            }
        }

        async function sendBroadcast() {
            const input = document.getElementById('broadcastText');
            const msg = input.value.trim();
            if (!msg) return;

            try {
                const res = await fetch(`${NODE_API_URL}/api/live-chat/send`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ author: 'Web Admin', text: msg })
                });
                const data = await res.json();
                if (data.success) {
                    input.value = '';
                    fetchActivityLogs();
                }
            } catch (e) {
                alert("Failed to send message. Is Node.js server running?");
            }
        }

        // Initialize check on page load
        document.addEventListener('DOMContentLoaded', () => {
            checkNodeServer();
            // Auto check status every 10 seconds
            setInterval(checkNodeServer, 10000);
        });
    </script>
</body>
</html>
