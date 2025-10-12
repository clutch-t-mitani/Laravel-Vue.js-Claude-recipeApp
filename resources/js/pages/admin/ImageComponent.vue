<template>
    <div class="image-management">
        <div class="page-header">
            <h1>📸 画像管理</h1>
            <p class="description">画像のアップロードと管理</p>
        </div>

        <!-- アップロードセクション -->
        <div class="upload-section">
			<div class="upload-card">
                <h2 class="section-title">画像をアップロード</h2>
                <div
					class="drop-zone"
					:class="{ 'drag-over': isDragging, 'has-file': previewUrl }"
					@dragover.prevent="isDragging = true"
					@dragleave.prevent="isDragging = false"
					@drop.prevent="onDrop"
					@click="triggerFileInput"
                >
					<div v-if="!previewUrl" class="drop-zone-content">
						<div class="upload-icon">📁</div>
						<p class="upload-text">クリックまたはドラッグ&ドロップ</p>
						<p class="upload-hint">JPG, PNG, GIF (最大10MB)</p>
					</div>

					<div v-else class="preview-area">
						<img :src="previewUrl" alt="preview" class="preview-image" />
						<button class="remove-preview-btn" @click.stop="removePreview">×</button>
					</div>
				</div>

				<input
					ref="fileInput"
					type="file"
					accept="image/*"
					@change="fileSelected"
					style="display: none;"
				/>

				<div v-if="fileInfo" class="file-info">
					<span class="file-icon">📄</span>
					<span class="file-name">{{ fileInfo.name }}</span>
					<span class="file-size">{{ formatFileSize(fileInfo.size) }}</span>
				</div>

				<button
					class="upload-btn"
					:class="{ 'uploading': isUploading }"
					:disabled="!fileInfo || isUploading"
					@click="fileUpload"
				>
					<span v-if="!isUploading">アップロード</span>
					<span v-else>アップロード中...</span>
				</button>

				<div v-if="uploadMessage" class="message" :class="uploadMessageType">
					{{ uploadMessage }}
				</div>
			</div>
		</div>

		<!-- 画像一覧セクション -->
		<div class="gallery-section">
			<div class="section-header">
			<h2 class="section-title">アップロード済み画像 ({{ images.length }})</h2>
			<button class="refresh-btn" @click="loadImages" :disabled="isLoading">
					🔄 更新
			</button>
			</div>

			<div v-if="isLoading" class="loading">
			<div class="spinner"></div>
			<p>読み込み中...</p>
			</div>

			<div v-else-if="images.length === 0" class="empty-state">
			<div class="empty-icon">📭</div>
				<p>まだ画像がアップロードされていません</p>
			</div>

			<div v-else class="image-grid">
				<div
					v-for="image in images"
					:key="image.id"
					class="image-card"
				>
					<div class="image-wrapper">
						<img :src="image.file_path" :alt="image.original_name" class="grid-image" />
					</div>
					<div class="image-info">
						<p class="image-name" :title="image.original_name">{{ image.original_name }}</p>
						<div class="image-meta">
							<span class="meta-item">{{ formatFileSize(image.file_size) }}</span>
							<span class="meta-item">{{ formatDate(image.created_at) }}</span>
						</div>
						<div v-if="image.uploaded_by" class="uploader-info">
							👤 {{ image.uploaded_by.name }}
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';

const fileInfo = ref(null);
const previewUrl = ref('');
const uploadMessage = ref('');
const uploadMessageType = ref('success');
const isUploading = ref(false);
const isDragging = ref(false);
const fileInput = ref(null);

const images = ref([]);
const isLoading = ref(false);

// ファイル選択
const triggerFileInput = () => {
        fileInput.value.click();
};

const fileSelected = (event) => {
    const file = event.target.files[0];
    if (file) {
        handleFile(file);
    }
};

// ドロップ処理
const onDrop = (event) => {
    isDragging.value = false;
    const file = event.dataTransfer.files[0];
    if (file && file.type.startsWith('image/')) {
        handleFile(file);
    } else {
showMessage('画像ファイルを選択してください', 'error');
    }
};

// ファイル処理
const handleFile = (file) => {
    if (file.size > 10 * 1024 * 1024) {
        showMessage('ファイルサイズは10MB以下にしてください', 'error');
        return;
    }

    fileInfo.value = file;
    previewUrl.value = URL.createObjectURL(file);
    uploadMessage.value = '';
};

// プレビュー削除
const removePreview = () => {
    fileInfo.value = null;
    previewUrl.value = '';
    uploadMessage.value = '';
    if (fileInput.value) {
        fileInput.value.value = '';
    }
};

// メッセージ表示
const showMessage = (msg, type = 'success') => {
    uploadMessage.value = msg;
    uploadMessageType.value = type;
};

// ファイルサイズフォーマット
const formatFileSize = (bytes) => {
    if (!bytes) return '0 B';
    if (bytes < 1024) return bytes + ' B';
    if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(1) + ' KB';
    return (bytes / (1024 * 1024)).toFixed(1) + ' MB';
};

// 日付フォーマット
const formatDate = (dateString) => {
    const date = new Date(dateString);
    const now = new Date();
    const diff = now - date;
    const days = Math.floor(diff / (1000 * 60 * 60 * 24));

    if (days === 0) return '今日';
    if (days === 1) return '昨日';
    if (days < 7) return `${days}日前`;
    return date.toLocaleDateString('ja-JP', { month: 'short', day: 'numeric' });
};

// アップロード処理
const fileUpload = async () => {
    if (!fileInfo.value) {
        showMessage('ファイルを選択してください', 'error');
        return;
    }

    isUploading.value = true;
    const formData = new FormData();
    formData.append('file', fileInfo.value);

    try {
        const res = await axios.post('/api/fileupload', formData, {
            headers: { 'Content-Type': 'multipart/form-data' }
        });

        if (res.data.success) {
            showMessage(res.data.message, 'success');
            removePreview();
            await loadImages(); // 画像一覧を再読み込み
        }
    } catch (err) {
        console.error('アップロードエラー:', err);
        const errorMsg = err.response?.data?.message || 'アップロードに失敗しました';
        showMessage(errorMsg, 'error');
    } finally {
        isUploading.value = false;
    }
};

// 画像一覧読み込み
const loadImages = async () => {
    isLoading.value = true;
    try {
        const res = await axios.get('/api/images');
        if (res.data.success) {
            images.value = res.data.data;
        }
    } catch (err) {
        console.error('画像一覧取得エラー:', err);
        showMessage('画像一覧の取得に失敗しました', 'error');
    } finally {
        isLoading.value = false;
    }
};

// 初期読み込み
onMounted(() => {
    loadImages();
});
</script>

<style scoped>
.image-management {
    max-width: 1200px;
    margin: 0 auto;
    padding: 40px 20px;
}

.page-header {
    text-align: center;
    margin-bottom: 48px;
}

.page-header h1 {
    font-size: 32px;
    font-weight: 700;
    color: #2c3e50;
    margin: 0 0 12px 0;
}

.description {
    font-size: 16px;
    color: #6c757d;
    margin: 0;
}

/* アップロードセクション */
.upload-section {
    margin-bottom: 64px;
}

.upload-card {
    background: white;
    border-radius: 16px;
    padding: 32px;
    box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
}

.section-title {
    font-size: 20px;
    font-weight: 600;
    color: #2c3e50;
    margin: 0 0 24px 0;
}

.drop-zone {
    border: 2px dashed #dee2e6;
    border-radius: 12px;
    padding: 48px 24px;
    text-align: center;
    cursor: pointer;
    transition: all 0.3s ease;
    background: #f8f9fa;
    margin-bottom: 20px;
}

.drop-zone:hover {
    border-color: #667eea;
    background: #f0f1ff;
}

.drop-zone.drag-over {
    border-color: #667eea;
    background: #e8eaff;
    transform: scale(1.02);
}

.drop-zone.has-file {
    padding: 0;
    border: none;
    background: transparent;
}

.drop-zone-content {
    pointer-events: none;
}

.upload-icon {
    font-size: 64px;
    margin-bottom: 16px;
}

.upload-text {
    font-size: 16px;
    font-weight: 600;
    color: #495057;
    margin: 0 0 8px 0;
}

.upload-hint {
    font-size: 14px;
    color: #6c757d;
    margin: 0;
}

.preview-area {
    position: relative;
    border-radius: 12px;
    overflow: hidden;
}

.preview-image {
    width: 100%;
    max-height: 400px;
    object-fit: contain;
    display: block;
}

.remove-preview-btn {
    position: absolute;
    top: 12px;
    right: 12px;
    width: 36px;
    height: 36px;
    background: rgba(0, 0, 0, 0.6);
    color: white;
    border: none;
    border-radius: 50%;
    font-size: 24px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
}

.remove-preview-btn:hover {
    background: rgba(220, 53, 69, 0.9);
    transform: scale(1.1);
}

.file-info {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 16px;
    background: #f8f9fa;
    border-radius: 8px;
    margin-bottom: 16px;
    font-size: 14px;
}

.file-icon {
    font-size: 20px;
}

.file-name {
    flex: 1;
    color: #495057;
    font-weight: 500;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.file-size {
    color: #6c757d;
}

.upload-btn {
    width: 100%;
    padding: 14px;
    font-size: 16px;
    font-weight: 600;
    color: white;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    border-radius: 10px;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
}

.upload-btn:hover:not(:disabled) {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(102, 126, 234, 0.5);
}

.upload-btn:disabled {
    opacity: 0.6;
    cursor: not-allowed;
    transform: none;
}

.upload-btn.uploading {
    background: linear-gradient(135deg, #6c757d 0%, #495057 100%);
}

.message {
    margin-top: 16px;
    padding: 12px 16px;
    border-radius: 8px;
    font-size: 14px;
    text-align: center;
    font-weight: 500;
}

.message.success {
    background: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
}

.message.error {
    background: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
}

/* ギャラリーセクション */
.gallery-section {
    background: white;
    border-radius: 16px;
    padding: 32px;
    box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
}

.section-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 24px;
}

.refresh-btn {
    padding: 8px 16px;
    background: #f8f9fa;
    border: 1px solid #dee2e6;
    border-radius: 8px;
    cursor: pointer;
    font-size: 14px;
    color: #495057;
    transition: all 0.3s ease;
}

.refresh-btn:hover:not(:disabled) {
    background: #e9ecef;
}

.refresh-btn:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}

.loading {
    text-align: center;
    padding: 60px 20px;
    color: #6c757d;
}

.spinner {
    width: 48px;
    height: 48px;
    margin: 0 auto 16px;
    border: 4px solid #f3f3f3;
    border-top: 4px solid #667eea;
    border-radius: 50%;
    animation: spin 1s linear infinite;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

.empty-state {
    text-align: center;
    padding: 60px 20px;
    color: #6c757d;
}

.empty-icon {
    font-size: 64px;
    margin-bottom: 16px;
}

.image-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
    gap: 24px;
}

.image-card {
    background: white;
    border: 1px solid #dee2e6;
    border-radius: 12px;
    overflow: hidden;
    transition: all 0.3s ease;
}

.image-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
}

.image-wrapper {
    width: 100%;
    height: 200px;
    overflow: hidden;
    background: #f8f9fa;
    display: flex;
    align-items: center;
    justify-content: center;
}

.grid-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.image-info {
    padding: 16px;
}

.image-name {
    font-size: 14px;
    font-weight: 600;
    color: #2c3e50;
    margin: 0 0 8px 0;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.image-meta {
    display: flex;
    gap: 12px;
    font-size: 12px;
    color: #6c757d;
    margin-bottom: 8px;
}

.meta-item {
    display: inline-block;
}

.uploader-info {
    font-size: 12px;
    color: #6c757d;
    padding: 6px 10px;
    background: #f8f9fa;
    border-radius: 6px;
    display: inline-block;
}

@media (max-width: 768px) {
    .image-management {
        padding: 24px 16px;
    }

    .page-header h1 {
        font-size: 24px;
    }

    .upload-card,
    .gallery-section {
        padding: 24px 16px;
    }

    .image-grid {
        grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
        gap: 16px;
    }

    .section-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 12px;
    }
}
</style>