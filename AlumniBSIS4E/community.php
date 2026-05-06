<?php
session_start();
require_once 'db_connect.php'; // expect $mysqli
// If you want to protect the page to logged-in only, uncomment:
// if (!isset($_SESSION['user_id'])) { header('Location: index.php'); exit; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8"/>
<meta name="viewport" content="width=device-width,initial-scale=1"/>
<title>Community Groups</title>
<link rel="stylesheet" href="community.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
/* tiny in-page fix for container spacing */
.container-fix { padding: 18px; }
</style>
</head>
<body>

<div class="container-fix">
  <div class="community-wrapper">
    <!-- Left: groups -->
    <div class="groups-list">
      <h3>Community Groups</h3>
      <div id="groupsContainer">Loading groups...</div>
    </div>

    <!-- Right: chat -->
    <div class="chat-area">
      <div id="chatHeader" class="chat-header" style="display:none">
        <img id="chatGroupAvatar" class="avatar" src="images/default.png" alt="grp">
        <div>
          <div class="title" id="chatGroupName">Select a group</div>
          <div class="sub" id="chatGroupDesc">Join a group to start chatting</div>
        </div>
        <div style="margin-left:auto;">
          <button id="leaveGroupBtn" class="join-btn" style="display:none">Leave</button>
        </div>
      </div>

      <div id="chatMessages" class="chat-messages">
        <p class="small-muted">No group selected.</p>
      </div>

      <div id="composerWrap" style="display:none;">
        <form id="composerForm" class="composer" enctype="multipart/form-data">
          <input type="text" id="messageInput" placeholder="Write a message..." autocomplete="off" required>
          <input type="file" id="messageImage" name="image" accept="image/*" style="display:none;">
          <button type="button" id="attachBtn" title="Attach image" style="background:#fff;border:1px solid #ddd;padding:8px;border-radius:8px;">
            <i class="fas fa-paperclip" style="color:#175515"></i>
          </button>
          <button type="submit" class="send"><i class="fas fa-paper-plane"></i> Send</button>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
/* client-side JS for the community page */
let currentGroupId = null;
let currentUserId = <?php echo isset($_SESSION['user_id']) ? intval($_SESSION['user_id']) : 'null'; ?>;
let currentUsername = <?php echo isset($_SESSION['username']) ? json_encode($_SESSION['username']) : 'null'; ?>;
let lastMessageId = 0;
let pollInterval = null;

// fetch groups
function loadGroups() {
  fetch('get_groups.php')
    .then(r => r.json())
    .then(groups => {
      const container = document.getElementById('groupsContainer');
      if (!groups || groups.length === 0) {
        container.innerHTML = '<p class="small-muted">No groups available.</p>';
        return;
      }
      container.innerHTML = groups.map(g => {
        return `
          <div class="group-item" data-id="${g.id}" role="button">
            <div class="meta">
              <div class="name">${escapeHtml(g.group_name)}</div>
              <div class="desc">${escapeHtml(g.group_description || '')}</div>
            </div>
            <div>
              <button class="join-btn" data-id="${g.id}">${g.is_member ? 'Joined' : 'Join'}</button>
            </div>
          </div>
        `;
      }).join('');

      // add event listeners
      document.querySelectorAll('.group-item').forEach(el => {
        el.addEventListener('click', e => {
          // if clicked on join button, handle join; else open chat
          if (e.target && e.target.classList.contains('join-btn')) return;
          const id = el.getAttribute('data-id');
          openGroup(id);
        });
      });

      document.querySelectorAll('.join-btn').forEach(btn => {
        btn.addEventListener('click', e => {
          e.stopPropagation();
          const id = btn.getAttribute('data-id');
          if (btn.classList.contains('joined')) {
            leaveGroup(id, btn);
          } else {
            joinGroup(id, btn);
          }
        });
      });
    })
    .catch(err => {
      console.error('Could not load groups', err);
      document.getElementById('groupsContainer').innerText = 'Error loading groups.';
    });
}

// join group
function joinGroup(groupId, btnElm) {
  fetch('join_group.php', {
    method: 'POST',
    headers: {'Content-Type':'application/x-www-form-urlencoded'},
    body: 'group_id=' + encodeURIComponent(groupId)
  })
  .then(r => r.text())
  .then(txt => {
    if (txt.trim() === 'success') {
      btnElm.classList.add('joined');
      btnElm.textContent = 'Joined';
      // open group immediately
      openGroup(groupId);
    } else {
      alert(txt);
    }
  });
}

// leave group
function leaveGroup(groupId, btnElm) {
  fetch('leave_group.php', {
    method: 'POST',
    headers: {'Content-Type':'application/x-www-form-urlencoded'},
    body: 'group_id=' + encodeURIComponent(groupId)
  })
  .then(r => r.text())
  .then(txt => {
    if (txt.trim() === 'success') {
      btnElm.classList.remove('joined');
      btnElm.textContent = 'Join';
      if (currentGroupId == groupId) {
        closeGroup();
      }
    } else {
      alert(txt);
    }
  });
}

// open group chat
function openGroup(groupId) {
  currentGroupId = groupId;
  lastMessageId = 0;
  // load header info & membership status
  fetch('get_group_info.php?group_id=' + encodeURIComponent(groupId))
    .then(r => r.json())
    .then(info => {
      document.getElementById('chatHeader').style.display = 'flex';
      document.getElementById('chatGroupName').innerText = info.group_name;
      document.getElementById('chatGroupDesc').innerText = info.group_description || '';
      // show leave button only if member
      const leaveBtn = document.getElementById('leaveGroupBtn');
      if (info.is_member) {
        leaveBtn.style.display = 'inline-block';
        leaveBtn.onclick = () => {
          if (confirm('Leave this group?')) {
            // find the join button and remove
            const jb = document.querySelector('.join-btn[data-id="'+groupId+'"]');
            leaveGroup(groupId, jb);
          }
        };
        document.getElementById('composerWrap').style.display = 'block';
      } else {
        leaveBtn.style.display = 'none';
        document.getElementById('composerWrap').style.display = 'none';
      }
      // load messages
      loadMessages(true);
      // start polling
      if (pollInterval) clearInterval(pollInterval);
      pollInterval = setInterval(loadMessages, 2000);
    });
}

// close group
function closeGroup() {
  currentGroupId = null;
  document.getElementById('chatHeader').style.display = 'none';
  document.getElementById('chatMessages').innerHTML = '<p class="small-muted">No group selected.</p>';
  document.getElementById('composerWrap').style.display = 'none';
  if (pollInterval) { clearInterval(pollInterval); pollInterval = null; }
}

// load messages
function loadMessages(initial=false) {
  if (!currentGroupId) return;
  const url = 'get_messages.php?group_id=' + encodeURIComponent(currentGroupId) + '&since_id=' + encodeURIComponent(lastMessageId);
  fetch(url)
    .then(r => r.json())
    .then(messages => {
      if (!messages || messages.length === 0) {
        if (initial) document.getElementById('chatMessages').innerHTML = '<p class="small-muted">No messages yet. Say hi!</p>';
        return;
      }
      const container = document.getElementById('chatMessages');
      if (initial) container.innerHTML = '';
      messages.forEach(m => {
        lastMessageId = Math.max(lastMessageId, Number(m.id));
        const div = document.createElement('div');
        div.className = 'msg' + (m.user_id == currentUserId ? ' me' : '');
        div.innerHTML = `
          <img src="${escapeHtml(m.profile_pic||'images/default.png')}" class="avatar" alt="p">
          <div class="bubble">
            <div class="meta">
              <span class="name">${escapeHtml(m.username)}</span>
              <span class="time">${escapeHtml(m.sent_at)}</span>
            </div>
            <div class="text">${escapeHtml(m.message).replace(/\n/g, '<br>')}</div>
            ${m.image ? '<img src="'+escapeHtml(m.image)+'" class="msg-img" />' : ''}
          </div>
        `;
        container.appendChild(div);
      });
      // scroll to bottom
      container.scrollTop = container.scrollHeight;
    })
    .catch(err => {
      console.error('load message error', err);
    });
}

// composer send
document.addEventListener('DOMContentLoaded', () => {
  const composer = document.getElementById('composerForm');
  const attachBtn = document.getElementById('attachBtn');
  const fileInput = document.getElementById('messageImage');

  attachBtn.addEventListener('click', ()=> fileInput.click());

  composer.addEventListener('submit', e => {
    e.preventDefault();
    if (!currentGroupId) { alert('Select a group first'); return; }
    if (!currentUserId) { alert('You must be logged in to send messages'); return; }

    const text = document.getElementById('messageInput').value.trim();
    const image = fileInput.files[0];

    if (!text && !image) { alert('Write a message or attach an image'); return; }

    const fd = new FormData();
    fd.append('group_id', currentGroupId);
    fd.append('message', text);
    if (image) fd.append('image', image);

    fetch('send_message.php', { method: 'POST', body: fd })
      .then(r => r.text())
      .then(txt => {
        if (txt.trim() === 'success') {
          document.getElementById('messageInput').value = '';
          fileInput.value = '';
          loadMessages(true);
        } else {
          alert(txt);
        }
      }).catch(err => {
        console.error('send error', err);
        alert('Network error');
      });
  });

  // initial load of groups
  loadGroups();
});

// small helper
function escapeHtml(s) {
  if (s === null || s === undefined) return '';
  return String(s).replace(/[&<>"']/g, function (m) {
    return ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m]);
  });
}
</script>

</body>
</html>
