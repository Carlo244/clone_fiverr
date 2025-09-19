<?php

class Categories extends Database
{

    public function createCategory($category_name)
    {
        $sql = "INSERT INTO categories (category_name) VALUES (?)";
        return $this->executeNonQuery($sql, [$category_name]);
    }

    public function getCategories($id = null)
    {
        if ($id) {
            $sql = "SELECT * FROM categories WHERE category_id = ?";
            return $this->executeQuerySingle($sql, [$id]);
        }

        $sql = "SELECT * FROM categories ORDER BY created_at DESC";
        return $this->executeQuery($sql);
    }

    public function updateCategory($category_id, $category_name)
    {
        $sql = "UPDATE categories SET category_name = ? WHERE category_id = ?";
        return $this->executeNonQuery($sql, [$category_name, $category_id]);
    }

    public function deleteCategory($category_id)
    {
        $sql = "DELETE FROM categories WHERE category_id = ?";
        return $this->executeNonQuery($sql, [$category_id]);
    }

    /* =======================
       SUBCATEGORY METHODS
    ======================= */

    public function createSubcategory($category_id, $subcategory_name)
    {
        $sql = "INSERT INTO subcategories (category_id, subcategory_name) VALUES (?, ?)";
        return $this->executeNonQuery($sql, [$category_id, $subcategory_name]);
    }

    public function getSubcategories($category_id = null)
    {
        if ($category_id) {
            $sql = "SELECT * FROM subcategories WHERE category_id = ? ORDER BY created_at DESC";
            return $this->executeQuery($sql, [$category_id]);
        }

        $sql = "SELECT * FROM subcategories ORDER BY created_at DESC";
        return $this->executeQuery($sql);
    }

    public function updateSubcategory($subcategory_id, $subcategory_name)
    {
        $sql = "UPDATE subcategories SET subcategory_name = ? WHERE subcategory_id = ?";
        return $this->executeNonQuery($sql, [$subcategory_name, $subcategory_id]);
    }

    public function deleteSubcategory($subcategory_id)
    {
        $sql = "DELETE FROM subcategories WHERE subcategory_id = ?";
        return $this->executeNonQuery($sql, [$subcategory_id]);
    }

    /* =======================
       COMBINED METHODS
    ======================= */

    public function getCategoriesWithSubcategories()
    {
        $sql = "SELECT c.category_id, c.category_name, 
                       s.subcategory_id, s.subcategory_name
                FROM categories c
                LEFT JOIN subcategories s 
                ON c.category_id = s.category_id
                ORDER BY c.category_name, s.subcategory_name";

        return $this->executeQuery($sql);
    }

    public function getAllWithSubcategories()
    {
        $sql = "SELECT c.category_id, c.category_name, s.subcategory_id, s.subcategory_name
                FROM categories c
                LEFT JOIN subcategories s ON c.category_id = s.category_id
                ORDER BY c.category_name, s.subcategory_name";

        $rows = $this->executeQuery($sql);
        $categories = [];

        foreach ($rows as $row) {
            $catId = $row['category_id'];
            if (!isset($categories[$catId])) {
                $categories[$catId] = [
                    'id' => $catId,
                    'name' => $row['category_name'],
                    'subcategories' => []
                ];
            }
            if (!empty($row['subcategory_id'])) {
                $categories[$catId]['subcategories'][] = [
                    'id' => $row['subcategory_id'],
                    'name' => $row['subcategory_name']
                ];
            }
        }

        return $categories;
    }
}