export const getRecipes = async (page = 1, perPage = 12) => {
	try {
		const params = new URLSearchParams({
			page: page.toString(),
			per_page: perPage.toString()
		});

		const response = await fetch(`/api/recipes/?${params}`);

		if (!response.ok) {
			throw new Error(`HTTP error! status: ${response.status}`);
		}

		const data = await response.json();
		return data;
	} catch (error) {
		console.error('レシピ取得エラー:', error);
		throw error;
	}
};

export const getRecipe = async (id) => {
	try {
		const response = await fetch(`/api/recipe/${id}`);

		if (!response.ok) {
			throw new Error(`HTTP error! status: ${response.status}`);
		}

		const data = await response.json();
		return data;
	} catch (error) {
		console.error('レシピ詳細取得エラー:', error);
		throw error;
	}
};