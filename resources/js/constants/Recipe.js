// レシピ難易度の定数
export const RECIPE_DIFFICULTY = {
  EASY: 1,
  NORMAL: 2,
  HARD: 3,
};

// 難易度ラベルのマッピング
export const DIFFICULTY_LABELS = {
  [RECIPE_DIFFICULTY.EASY]: '簡単',
  [RECIPE_DIFFICULTY.NORMAL]: '普通',
  [RECIPE_DIFFICULTY.HARD]: '難しい',
};

// 難易度テキスト取得関数
export const getDifficultyText = (difficulty) => {
  return DIFFICULTY_LABELS[difficulty] || '不明';
};

// 難易度の配列（セレクトボックス等で使用）
export const DIFFICULTY_OPTIONS = [
  { value: RECIPE_DIFFICULTY.EASY, label: DIFFICULTY_LABELS[RECIPE_DIFFICULTY.EASY] },
  { value: RECIPE_DIFFICULTY.NORMAL, label: DIFFICULTY_LABELS[RECIPE_DIFFICULTY.NORMAL] },
  { value: RECIPE_DIFFICULTY.HARD, label: DIFFICULTY_LABELS[RECIPE_DIFFICULTY.HARD] },
];