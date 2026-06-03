<?php
include "config.php";
if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$current_user_id = $_SESSION['user_id'];
$receiver_id = $_GET['user_id'] ?? null;

if (!$receiver_id) {
    // Redirect to inbox or show error if no receiver is specified
    header("Location: chat_inbox.php");
    exit();
}

// Get receiver user details
$stmt = $pdo->prepare("SELECT id, username, profile_pic FROM users WHERE id = ?");
$stmt->execute([$receiver_id]);
$receiver_user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$receiver_user) {
    // Redirect or show error if receiver user not found
    header("Location: chat_inbox.php");
    exit();
}

$page_title = "Chat with " . htmlspecialchars($receiver_user['username']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
    <title><?php echo $page_title; ?> - EduSwap</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <!-- PeerJS for WebRTC signaling -->
    <script src="https://unpkg.com/peerjs@1.5.4/dist/peerjs.min.js"></script>
    <style>
        /* Custom styles from index.php for global appearance */
        :root {
            --primary: #667eea;
            --secondary: #764ba2;
            --accent: #f093fb;
            --dark-bg: #0a0f1e;
            --glass-bg: rgba(15, 25, 45, 0.6);
            --glass-border: rgba(255, 255, 255, 0.08);
            --text-primary: #e2e8f0;
            --text-secondary: #a0b3d9;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: var(--dark-bg);
            color: var(--text-primary);
            overflow-x: hidden;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Glassmorphism Effect */
        .glass {
            background: var(--glass-bg);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid var(--glass-border);
            border-radius: 20px;
        }

        /* Navigation */
        .navbar {
            background: rgba(10, 15, 30, 0.8) !important;
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(102, 126, 234, 0.2);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.5);
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.8rem;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .nav-link {
            color: var(--text-primary) !important;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .nav-link:hover {
            color: var(--primary) !important;
            transform: translateY(-2px);
        }

        /* Chat Specific Styles */
        .chat-container {
            flex-grow: 1;
            padding-top: 80px;
            background: var(--dark-bg);
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .chat-box {
            width: 100%;
            max-width: 700px;
            height: 80vh;
            background: var(--glass-bg);
            border: 1px solid var(--glass-border);
            border-radius: 20px;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .chat-header {
            background: rgba(10, 15, 30, 0.9) !important;
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--glass-border);
            padding: 1rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            color: var(--text-primary);
        }

        .header-left {
            display: flex;
            align-items: center;
        }

        .call-buttons {
            display: flex;
            gap: 12px;
        }

        .call-btn {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid var(--glass-border);
            border-radius: 50%;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .call-btn:hover {
            transform: scale(1.05);
        }

        .call-btn.audio-call:hover {
            background: #28a745;
            border-color: #28a745;
        }

        .call-btn.video-call:hover {
            background: #dc3545;
            border-color: #dc3545;
        }

        .call-btn i {
            font-size: 1.2rem;
        }

        .chat-messages {
            flex-grow: 1;
            padding: 1rem;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
        }

        .message-bubble {
            max-width: 70%;
            padding: 0.75rem 1rem;
            border-radius: 1.2rem;
            margin-bottom: 0.5rem;
            word-wrap: break-word;
        }

        .message-me {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            align-self: flex-end;
            border-bottom-right-radius: 0.3rem;
        }

        .message-other {
            background: rgba(255, 255, 255, 0.1);
            color: var(--text-primary);
            align-self: flex-start;
            border-bottom-left-radius: 0.3rem;
        }

        .message-timestamp {
            font-size: 0.7rem;
            color: var(--text-secondary);
            margin-top: 0.2rem;
        }

        .chat-input-area {
            border-top: 1px solid var(--glass-border);
            padding: 1rem;
            background: rgba(10, 15, 30, 0.9) !important;
        }

        .chat-input-area .form-control {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid var(--glass-border);
            color: var(--text-primary);
        }

        .chat-input-area .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 0.25rem rgba(102, 126, 234, 0.25);
        }

        .chat-input-area .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border: none;
        }
        
        .chat-input-area .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
            color: white;
        }

        .chat-file-link {
            color: white;
            text-decoration: underline;
        }

        /* Call Modal Styles */
        .call-modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.9);
            z-index: 2000;
            display: flex;
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(10px);
        }

        .call-container {
            background: var(--dark-bg);
            border-radius: 20px;
            padding: 20px;
            max-width: 800px;
            width: 90%;
            border: 1px solid var(--glass-border);
            box-shadow: 0 0 40px rgba(0,0,0,0.5);
        }

        .video-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            justify-content: center;
            margin-bottom: 20px;
        }

        .video-box {
            flex: 1;
            min-width: 250px;
            position: relative;
            background: #000;
            border-radius: 12px;
            overflow: hidden;
            aspect-ratio: 4/3;
        }

        .video-box video {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .video-label {
            position: absolute;
            bottom: 10px;
            left: 10px;
            background: rgba(0,0,0,0.6);
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 12px;
            color: white;
        }

        .call-controls {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 20px;
        }

        .call-control-btn {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            border: none;
            font-size: 1.3rem;
            transition: all 0.2s;
        }

        .call-control-btn.end-call {
            background: #dc3545;
            color: white;
        }

        .call-control-btn.mic-toggle, .call-control-btn.video-toggle {
            background: rgba(255,255,255,0.2);
            color: white;
        }

        .call-control-btn:hover {
            transform: scale(1.05);
        }

        .incoming-call-toast {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: var(--glass-bg);
            backdrop-filter: blur(12px);
            border: 1px solid var(--glass-border);
            border-radius: 12px;
            padding: 15px 20px;
            z-index: 1500;
            display: flex;
            align-items: center;
            gap: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.3);
        }

        .incoming-call-toast button {
            padding: 6px 15px;
            border-radius: 25px;
        }

        @keyframes ring {
            0% { transform: rotate(0); }
            25% { transform: rotate(5deg); }
            75% { transform: rotate(-5deg); }
            100% { transform: rotate(0); }
        }

        .ringing-animation {
            animation: ring 0.5s ease-in-out infinite;
        }
    </style>
</head>
<body>
    <?php include "navigation.php"; ?>

    <div class="chat-container">
        <div class="chat-box shadow-lg">
            <div class="chat-header">
                <div class="header-left">
                    <a href="chat_inbox.php" class="text-white me-3"><i class="fas fa-arrow-left"></i></a>
                    <?= displayUserAvatar($receiver_user, 40); ?>
                    <h5 class="mb-0 ms-2"><?= htmlspecialchars($receiver_user['username']); ?></h5>
                </div>
                <div class="call-buttons">
                    <div class="call-btn audio-call" id="audioCallBtn" title="Audio Call">
                        <i class="fas fa-phone-alt"></i>
                    </div>
                    <div class="call-btn video-call" id="videoCallBtn" title="Video Call">
                        <i class="fas fa-video"></i>
                    </div>
                </div>
            </div>

            <div class="chat-messages" id="chat-messages">
                <!-- Messages will be loaded here via AJAX -->
            </div>

            <div class="chat-input-area">
                <form id="chat-form" enctype="multipart/form-data">
                    <input type="hidden" name="receiver_id" value="<?= $receiver_id; ?>">
                    <div class="input-group">
                        <input type="text" 
                               name="message" 
                               id="message-input" 
                               class="form-control" 
                               placeholder="Type your message..." 
                               autocomplete="off">
                        <label for="file-upload" class="btn btn-outline-secondary d-flex align-items-center me-2" style="border-color: var(--glass-border);">
                            <i class="fas fa-paperclip text-white"></i>
                            <input type="file" name="file" id="file-upload" style="display: none;">
                        </label>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-paper-plane"></i> Send
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 800, once: true });

        // ==================== CHAT FUNCTIONALITY ====================
        const chatMessages = document.getElementById('chat-messages');
        const chatForm = document.getElementById('chat-form');
        const messageInput = document.getElementById('message-input');
        const fileInput = document.getElementById('file-upload');
        const receiverId = document.querySelector('input[name="receiver_id"]').value;
        const currentUserId = <?= json_encode($current_user_id) ?>;
        const receiverUsername = <?= json_encode($receiver_user['username']) ?>;

        function scrollToBottom() {
            chatMessages.scrollTop = chatMessages.scrollHeight;
        }

        function loadMessages() {
            fetch('chat_load.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'receiver_id=' + encodeURIComponent(receiverId)
            })
            .then(res => res.text())
            .then(html => {
                chatMessages.innerHTML = html;
                scrollToBottom();
            })
            .catch(err => console.error('Load Error:', err));
        }

        chatForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            fetch('chat_send.php', {
                method: 'POST',
                body: formData
            })
            .then(res => res.text())
            .then(data => {
                console.log("SERVER:", data);
                messageInput.value = '';
                fileInput.value = '';
                loadMessages();
            })
            .catch(err => console.error('Send Error:', err));
        });

        loadMessages();
        setInterval(loadMessages, 3000);

        // ==================== WEBRTC CALL FUNCTIONALITY ====================
        // Configuration for PeerJS - Use a public PeerJS server (or replace with your own)
        // For production, you should set up your own PeerJS server
        const peer = new Peer({
            host: '0.peerjs.com',
            port: 443,
            path: '/',
            secure: true,
            config: {
                iceServers: [
                    { urls: 'stun:stun.l.google.com:19302' },
                    { urls: 'stun:stun1.l.google.com:19302' }
                ]
            }
        });

        let localStream = null;
        let currentCall = null;
        let callType = null; // 'audio' or 'video'
        let isCallActive = false;
        let peerId = null;

        // Generate a unique ID for this peer based on user ID
        peer.on('open', (id) => {
            peerId = id;
            console.log('My peer ID:', peerId);
            
            // Register this peer ID with server for call signaling
            fetch('call_register.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'peer_id=' + encodeURIComponent(peerId)
            }).catch(err => console.error('Register error:', err));
        });

        // Listen for incoming calls
        peer.on('call', (incomingCall) => {
            console.log('Incoming call from:', incomingCall.peer);
            
            // Check if we're already in a call
            if (isCallActive) {
                // Decline the call if busy
                incomingCall.close();
                return;
            }
            
            // Determine call type from metadata
            const callType = incomingCall.metadata?.type || 'video';
            
            // Show incoming call notification
            showIncomingCallNotification(incomingCall, callType);
        });

        function showIncomingCallNotification(incomingCall, callType) {
            // Remove any existing toast
            const existingToast = document.querySelector('.incoming-call-toast');
            if (existingToast) existingToast.remove();
            
            const toast = document.createElement('div');
            toast.className = 'incoming-call-toast';
            toast.innerHTML = `
                <i class="fas fa-${callType === 'audio' ? 'phone-alt' : 'video'} fa-2x ringing-animation" style="color: #667eea;"></i>
                <div>
                    <strong>${receiverUsername}</strong><br>
                    <small>Incoming ${callType} call...</small>
                </div>
                <div>
                    <button class="btn btn-success btn-sm accept-call-btn"><i class="fas fa-check"></i> Accept</button>
                    <button class="btn btn-danger btn-sm decline-call-btn"><i class="fas fa-times"></i> Decline</button>
                </div>
            `;
            document.body.appendChild(toast);
            
            toast.querySelector('.accept-call-btn').onclick = async () => {
                toast.remove();
                await acceptCall(incomingCall, callType);
            };
            
            toast.querySelector('.decline-call-btn').onclick = () => {
                incomingCall.close();
                toast.remove();
                showNotification('Call declined', 'info');
            };
            
            // Auto-decline after 30 seconds
            setTimeout(() => {
                if (document.body.contains(toast)) {
                    incomingCall.close();
                    toast.remove();
                }
            }, 30000);
        }

        async function acceptCall(incomingCall, callType) {
            try {
                // Get user media based on call type
                const constraints = {
                    audio: true,
                    video: callType === 'video'
                };
                
                localStream = await navigator.mediaDevices.getUserMedia(constraints);
                
                // Answer the call with our stream
                incomingCall.answer(localStream);
                currentCall = incomingCall;
                isCallActive = true;
                
                // Setup call event handlers
                setupCallEventHandlers(incomingCall);
                
                // Show call interface
                showCallInterface(callType, incomingCall.peer);
                
                // When call gets remote stream
                incomingCall.on('stream', (remoteStream) => {
                    const remoteVideo = document.getElementById('remoteVideo');
                    if (remoteVideo) {
                        remoteVideo.srcObject = remoteStream;
                    }
                });
                
            } catch (err) {
                console.error('Error accepting call:', err);
                showNotification('Could not access camera/microphone', 'error');
            }
        }

        async function startCall(type) {
            if (isCallActive) {
                showNotification('Already in a call', 'warning');
                return;
            }
            
            try {
                // Get user media
                const constraints = {
                    audio: true,
                    video: type === 'video'
                };
                
                localStream = await navigator.mediaDevices.getUserMedia(constraints);
                callType = type;
                
                // Get receiver's peer ID from server
                const response = await fetch('get_peer_id.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: 'user_id=' + encodeURIComponent(receiverId)
                });
                
                const data = await response.json();
                
                if (data.peer_id && data.peer_id !== peerId) {
                    // Make the call
                    const call = peer.call(data.peer_id, localStream, {
                        metadata: { type: type, caller: currentUserId }
                    });
                    
                    currentCall = call;
                    isCallActive = true;
                    
                    // Setup call handlers
                    setupCallEventHandlers(call);
                    
                    // Show call interface
                    showCallInterface(type, receiverUsername);
                    
                    // Handle remote stream
                    call.on('stream', (remoteStream) => {
                        const remoteVideo = document.getElementById('remoteVideo');
                        if (remoteVideo) {
                            remoteVideo.srcObject = remoteStream;
                        }
                    });
                    
                } else {
                    throw new Error('User not available for call');
                }
                
            } catch (err) {
                console.error('Call error:', err);
                showNotification('Cannot start call. User might be offline.', 'error');
                if (localStream) {
                    localStream.getTracks().forEach(track => track.stop());
                    localStream = null;
                }
                isCallActive = false;
            }
        }

        function setupCallEventHandlers(call) {
            call.on('close', () => {
                endCall();
            });
            
            call.on('error', (err) => {
                console.error('Call error:', err);
                showNotification('Call ended or connection lost', 'error');
                endCall();
            });
        }

        function showCallInterface(type, remoteName) {
            // Remove existing call modal if any
            const existingModal = document.querySelector('.call-modal');
            if (existingModal) existingModal.remove();
            
            const modal = document.createElement('div');
            modal.className = 'call-modal';
            modal.innerHTML = `
                <div class="call-container">
                    <div class="video-grid">
                        <div class="video-box">
                            <video id="localVideo" autoplay muted playsinline></video>
                            <div class="video-label">You (${type === 'audio' ? 'Audio' : 'Video'})</div>
                        </div>
                        <div class="video-box">
                            <video id="remoteVideo" autoplay playsinline></video>
                            <div class="video-label">${remoteName}</div>
                        </div>
                    </div>
                    <div class="call-controls">
                        <button class="call-control-btn mic-toggle" id="toggleMicBtn" title="Mute Microphone">
                            <i class="fas fa-microphone"></i>
                        </button>
                        ${type === 'video' ? '<button class="call-control-btn video-toggle" id="toggleVideoBtn" title="Turn Off Camera"><i class="fas fa-video"></i></button>' : ''}
                        <button class="call-control-btn end-call" id="endCallBtn" title="End Call">
                            <i class="fas fa-phone-slash"></i>
                        </button>
                    </div>
                </div>
            `;
            document.body.appendChild(modal);
            
            // Set local video stream
            const localVideo = document.getElementById('localVideo');
            if (localVideo && localStream) {
                localVideo.srcObject = localStream;
            }
            
            // Toggle mic
            const toggleMicBtn = document.getElementById('toggleMicBtn');
            let micEnabled = true;
            toggleMicBtn.onclick = () => {
                if (localStream) {
                    const audioTracks = localStream.getAudioTracks();
                    audioTracks.forEach(track => {
                        track.enabled = !track.enabled;
                    });
                    micEnabled = !micEnabled;
                    toggleMicBtn.innerHTML = micEnabled ? '<i class="fas fa-microphone"></i>' : '<i class="fas fa-microphone-slash"></i>';
                    toggleMicBtn.title = micEnabled ? 'Mute Microphone' : 'Unmute Microphone';
                }
            };
            
            // Toggle video (if video call)
            const toggleVideoBtn = document.getElementById('toggleVideoBtn');
            if (toggleVideoBtn) {
                let videoEnabled = true;
                toggleVideoBtn.onclick = () => {
                    if (localStream) {
                        const videoTracks = localStream.getVideoTracks();
                        videoTracks.forEach(track => {
                            track.enabled = !track.enabled;
                        });
                        videoEnabled = !videoEnabled;
                        toggleVideoBtn.innerHTML = videoEnabled ? '<i class="fas fa-video"></i>' : '<i class="fas fa-video-slash"></i>';
                        toggleVideoBtn.title = videoEnabled ? 'Turn Off Camera' : 'Turn On Camera';
                    }
                };
            }
            
            // End call button
            const endCallBtn = document.getElementById('endCallBtn');
            endCallBtn.onclick = () => {
                endCall();
            };
        }

        function endCall() {
            // Close the peer connection
            if (currentCall) {
                currentCall.close();
                currentCall = null;
            }
            
            // Stop local stream tracks
            if (localStream) {
                localStream.getTracks().forEach(track => {
                    track.stop();
                });
                localStream = null;
            }
            
            isCallActive = false;
            callType = null;
            
            // Remove call modal
            const modal = document.querySelector('.call-modal');
            if (modal) modal.remove();
            
            showNotification('Call ended', 'info');
        }

        function showNotification(message, type = 'info') {
            // Simple toast notification
            const toast = document.createElement('div');
            toast.className = 'position-fixed bottom-0 end-0 m-3 p-3 rounded shadow';
            toast.style.backgroundColor = type === 'error' ? '#dc3545' : type === 'warning' ? '#ffc107' : '#28a745';
            toast.style.color = 'white';
            toast.style.zIndex = '3000';
            toast.style.borderRadius = '12px';
            toast.innerText = message;
            document.body.appendChild(toast);
            setTimeout(() => toast.remove(), 3000);
        }

        // Event listeners for call buttons
        document.getElementById('audioCallBtn').addEventListener('click', () => startCall('audio'));
        document.getElementById('videoCallBtn').addEventListener('click', () => startCall('video'));
        
        // Handle page unload - clean up
        window.addEventListener('beforeunload', () => {
            if (localStream) {
                localStream.getTracks().forEach(track => track.stop());
            }
            if (currentCall) {
                currentCall.close();
            }
            // Notify server to remove peer ID
            fetch('call_register.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'peer_id='
            }).catch(() => {});
        });
    </script>
</body>
</html>