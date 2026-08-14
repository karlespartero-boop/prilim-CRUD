/**
 * Shoe Store Node.js Microservice Server
 * 
 * Provides real-time metrics, system diagnostic information, 
 * product recommendation algorithms, and live store activity feeds.
 */

const http = require('http');
const url = require('url');
const os = require('os');

const PORT = process.env.PORT || 3000;

// In-memory activity store for live stream
const activityLogs = [
    { id: 1, author: "System Node.js", text: "Node.js service initialized successfully on port " + PORT, timestamp: new Date(Date.now() - 300000).toLocaleTimeString() },
    { id: 2, author: "Inventory Engine", text: "Automated stock check completed: All products within normal parameters", timestamp: new Date(Date.now() - 120000).toLocaleTimeString() },
    { id: 3, author: "Node Recommender", text: "Updated real-time trending products algorithm", timestamp: new Date().toLocaleTimeString() }
];

// Product recommendations database computed by Node.js
const recommendedProducts = [
    { id: 101, name: "Air Jordan 1 Retro High", category: "Sneakers", price: 180.00, matchScore: "98%", nodeTag: "Best Match", stock: 14 },
    { id: 102, name: "Nike Air Max 270", category: "Running", price: 150.00, matchScore: "94%", nodeTag: "Trending Fast", stock: 8 },
    { id: 103, name: "Adidas Ultraboost Light", category: "Running", price: 190.00, matchScore: "91%", nodeTag: "High Comfort", stock: 22 },
    { id: 104, name: "Puma RS-X Bold", category: "Casual", price: 110.00, matchScore: "87%", nodeTag: "Budget Pick", stock: 5 },
    { id: 105, name: "New Balance 574 Core", category: "Lifestyle", price: 90.00, matchScore: "85%", nodeTag: "Classic", stock: 19 }
];

const server = http.createServer((req, res) => {
    // Enable CORS for frontend integration
    res.setHeader('Access-Control-Allow-Origin', '*');
    res.setHeader('Access-Control-Allow-Methods', 'GET, POST, OPTIONS');
    res.setHeader('Access-Control-Allow-Headers', 'Content-Type');

    // Handle CORS preflight
    if (req.method === 'OPTIONS') {
        res.writeHead(204);
        res.end();
        return;
    }

    const parsedUrl = url.parse(req.url, true);
    const pathname = parsedUrl.pathname;

    res.setHeader('Content-Type', 'application/json');

    // Route handling
    if (pathname === '/' || pathname === '/api/status') {
        const mem = process.memoryUsage();
        res.writeHead(200);
        res.end(JSON.stringify({
            status: 'online',
            service: 'Shoe Store Node.js Service',
            port: PORT,
            nodeVersion: process.version,
            uptimeSeconds: Math.floor(process.uptime()),
            memoryUsage: {
                rssMB: (mem.rss / 1024 / 1024).toFixed(2),
                heapTotalMB: (mem.heapTotal / 1024 / 1024).toFixed(2),
                heapUsedMB: (mem.heapUsed / 1024 / 1024).toFixed(2)
            },
            timestamp: new Date().toISOString()
        }));
    } 
    else if (pathname === '/api/system-info') {
        res.writeHead(200);
        res.end(JSON.stringify({
            nodeVersion: process.version,
            execPath: process.execPath,
            platform: os.platform(),
            arch: os.arch(),
            cpusCount: os.cpus().length,
            cpuModel: os.cpus()[0] ? os.cpus()[0].model : 'Generic CPU',
            totalMemGB: (os.totalmem() / 1073741824).toFixed(2),
            freeMemGB: (os.freemem() / 1073741824).toFixed(2),
            osUptimeHours: (os.uptime() / 3600).toFixed(2),
            processPid: process.pid
        }));
    }
    else if (pathname === '/api/products/recommendations') {
        res.writeHead(200);
        res.end(JSON.stringify({
            success: true,
            generatedAt: new Date().toISOString(),
            algorithm: 'Node.js Dynamic Affinity Matrix v1.4',
            count: recommendedProducts.length,
            data: recommendedProducts
        }));
    }
    else if (pathname === '/api/live-chat/messages' && req.method === 'GET') {
        res.writeHead(200);
        res.end(JSON.stringify({
            success: true,
            logs: activityLogs
        }));
    }
    else if (pathname === '/api/live-chat/send' && req.method === 'POST') {
        let body = '';
        req.on('data', chunk => { body += chunk.toString(); });
        req.on('end', () => {
            try {
                const data = JSON.parse(body || '{}');
                const author = data.author || 'Anonymous User';
                const text = data.text || 'Notification triggered';

                const newLog = {
                    id: activityLogs.length + 1,
                    author: author,
                    text: text,
                    timestamp: new Date().toLocaleTimeString()
                };

                activityLogs.unshift(newLog);
                if (activityLogs.length > 20) activityLogs.pop(); // Keep last 20

                res.writeHead(200);
                res.end(JSON.stringify({ success: true, newLog: newLog, totalLogs: activityLogs.length }));
            } catch (err) {
                res.writeHead(400);
                res.end(JSON.stringify({ success: false, error: 'Invalid JSON payload' }));
            }
        });
    }
    else if (pathname === '/api/node-check') {
        res.writeHead(200);
        res.end(JSON.stringify({
            installed: true,
            message: 'Node.js is successfully running on your system!',
            version: process.version,
            path: process.execPath,
            serverPort: PORT
        }));
    }
    else {
        res.writeHead(404);
        res.end(JSON.stringify({ error: 'Endpoint not found' }));
    }
});

server.listen(PORT, () => {
    console.log(`=================================================`);
    console.log(`👟 Shoe Store Node.js Server active on Port ${PORT}`);
    console.log(`Node.js Version: ${process.version}`);
    console.log(`Executable Path: ${process.execPath}`);
    console.log(`Status URL: http://localhost:${PORT}/api/status`);
    console.log(`=================================================`);
});
