# 📦 Node.js Installation & System Requirements Guide

This document provides a comprehensive guide on hardware/software requirements, step-by-step installation instructions, environment PATH configuration, and operational commands for running Node.js within the **Shoe Store Management System**.

---

## 📋 1. System Requirements

Before installing Node.js, ensure your host environment meets the following baseline requirements:

| Component | Minimum Requirement | Recommended Specification |
| :--- | :--- | :--- |
| **Operating System** | Windows 10 (64-bit), macOS 10.15+, or Linux (Ubuntu 20.04+) | Windows 11 (64-bit) / Linux Server |
| **Processor** | 1 GHz Dual-Core | 2.0 GHz Quad-Core or higher |
| **RAM / Memory** | 2 GB RAM | 4 GB+ RAM |
| **Disk Space** | 500 MB free storage | 1 GB+ free storage (for `node_modules` & logs) |
| **Network & Ports** | Port `3000` available for Node REST API | Port `3000` (Node.js API) & `80`/`8080` (XAMPP Apache) |
| **PHP Environment** | XAMPP with PHP 8.0+ & Apache | XAMPP / WAMP with PHP 8.2+ |

---

## 🚀 2. Step-by-Step Node.js Installation Guide

### Option A: Official Windows Installer (.msi)

1. **Download Installer**:
   - Visit the official Node.js website: [https://nodejs.org/](https://nodejs.org/)
   - Download the **LTS (Long Term Support)** installer (e.g., v20.x or v24.x 64-bit `.msi`).

2. **Run Setup Wizard**:
   - Double-click the downloaded `.msi` file to launch the **Node.js Setup Wizard**.
   - Click **Next**, accept the License Agreement, and choose the destination folder (default: `C:\Program Files\nodejs\`).
   - On the **Custom Setup** screen, ensure **Add to PATH** is selected (it is enabled by default).
   - Complete the wizard and click **Finish**.

3. **Verify Installation**:
   Open a new Command Prompt or PowerShell window and run:
   ```bash
   node -v
   npm -v
   ```
   *Expected Output*:
   ```text
   v24.19.0 (or your installed LTS version)
   11.17.0
   ```

---

## 🛠️ 3. Environment PATH Setup & Troubleshooting

If typing `node -v` returns an error such as:
> *'node' is not recognized as an internal or external command*

Follow these steps to manually add Node.js to your Windows Environment Variables:

1. Press `Win + R`, type `sysdm.cpl`, and press **Enter**.
2. Go to the **Advanced** tab and click **Environment Variables**.
3. Under **System variables** (or **User variables**), select **Path** and click **Edit**.
4. Click **New** and add the path to your Node.js directory:
   `C:\Program Files\nodejs\`
5. Click **OK** on all dialog windows to save.
6. Restart your terminal / VS Code / Command Prompt and test `node -v` again.

---

## ⚙️ 4. Node.js Integration in the Shoe Store Project

The Shoe Store project utilizes Node.js as a secondary microservice layer operating alongside XAMPP Apache PHP.

### File Structure:
- `server.js`: The Node.js REST API & real-time metrics server (listens on `http://localhost:3000`).
- `package.json`: Project manifest file specifying scripts and metadata.
- `node_services.php`: Web page frontend in the Shoe Store application that consumes Node.js APIs.

### How to Start the Node.js Server:

#### Method 1: Using Node Executable
```powershell
node server.js
```
*Or if Node.js path is not in PATH:*
```powershell
& "C:\Program Files\nodejs\node.exe" server.js
```

#### Method 2: Using NPM Script
```powershell
npm start
```

---

## 📡 5. Node.js API Endpoints Reference

Once `server.js` is running on port `3000`, the following endpoints become available:

| Endpoint | Method | Description |
| :--- | :--- | :--- |
| `http://localhost:3000/api/status` | `GET` | Returns server health, uptime, memory, and Node version. |
| `http://localhost:3000/api/system-info` | `GET` | Returns OS platform, CPU architecture, process ID, and host stats. |
| `http://localhost:3000/api/products/recommendations` | `GET` | Node-calculated product recommendations and analytics. |
| `http://localhost:3000/api/live-chat/messages` | `GET` | Retrieves active store broadcast logs. |
| `http://localhost:3000/api/live-chat/send` | `POST` | Dispatches a new live store broadcast notification. |

---

## ⚡ 6. Quick Verification Checklist

- [x] Node.js binary installed (`C:\Program Files\nodejs\node.exe`)
- [x] Node.js version verified (`v24.19.0`)
- [x] `server.js` configured with CORS support
- [x] New project page `node_services.php` created and linked in sidebar
- [x] API endpoints tested and responding on `http://localhost:3000`
