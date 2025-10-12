<template>
    <div class="content">
        <h1>File Upload</h1>
        <p><input type="file" @change="fileSelected" /></p>
		<button @click="fileUpload">アップロード</button>
    </div>
	<img :src="filePath" alt="Profile Image" class="" v-if="filePath">

</template>

<script setup>
import { ref } from 'vue';

const fileInfo = ref("");
const filePath = ref("")

const fileSelected = (event) => {
    fileInfo.value = event.target.files[0];
};	
// アップロードボタン押下時に呼ばれる
const fileUpload = async () => {
	if (!fileInfo.value) {
		alert('ファイルを選択してください')
		return
	}

	// FormDataオブジェクトを作成
	const formData = new FormData()
	formData.append('file', fileInfo.value)

	axios.post('/api/fileupload', formData, {
		headers: { 'Content-Type': 'multipart/form-data' }
	})
	.then(res => {
		filePath.value = res.data.file_path
		console.log(res.data)
	})
	.catch(err => console.error(err));
}
</script>