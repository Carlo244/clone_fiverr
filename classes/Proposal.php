<?php

class Proposal extends Database
{
    public function createProposal($freelancer_id, $title, $description, $category_id, $subcategory_id, $price, $image_url = null)
    {
        $sql = "INSERT INTO proposals 
            (freelancer_id, title, description, category_id, subcategory_id, price, image_url) 
            VALUES (?, ?, ?, ?, ?, ?, ?)";

        return $this->executeNonQuery($sql, [
            $freelancer_id,
            $title,
            $description,
            $category_id,
            $subcategory_id,
            $price,
            $image_url
        ]);
    }



    public function getProposals($id = null)
    {
        if ($id) {
            $sql = "SELECT p.*, u.username, c.category_name, s.subcategory_name
                FROM proposals p
                JOIN fiverr_clone_users u ON p.freelancer_id = u.user_id
                JOIN categories c ON p.category_id = c.category_id
                JOIN subcategories s ON p.subcategory_id = s.subcategory_id
                WHERE p.proposal_id = ?";
            return $this->executeQuerySingle($sql, [$id]);
        }

        $sql = "SELECT p.*, u.username, c.category_name, s.subcategory_name
            FROM proposals p
            JOIN fiverr_clone_users u ON p.freelancer_id = u.user_id
            JOIN categories c ON p.category_id = c.category_id
            JOIN subcategories s ON p.subcategory_id = s.subcategory_id
            ORDER BY p.created_at DESC";
        return $this->executeQuery($sql);
    }



    public function getProposalsByUserID($user_id)
    {
        $sql = "SELECT Proposals.*, fiverr_clone_users.*, 
                Proposals.date_added AS proposals_date_added
                FROM Proposals JOIN fiverr_clone_users ON 
                Proposals.user_id = fiverr_clone_users.user_id
                WHERE proposals.user_id = ?
                ORDER BY Proposals.date_added DESC";
        return $this->executeQuery($sql, [$user_id]);
    }

    public function updateProposal($description, $min_price, $max_price, $proposal_id, $image = "")
    {
        if (!empty($image)) {
            $sql = "UPDATE Proposals SET description = ?, image = ?, min_price = ?, max_price = ? WHERE Proposal_id = ?";
            return $this->executeNonQuery($sql, [
                $description,
                $image,
                $min_price,
                $max_price,
                $proposal_id
            ]);
        } else {
            $sql = "UPDATE Proposals SET description = ?, min_price = ?, max_price = ? WHERE Proposal_id = ?";
            return $this->executeNonQuery($sql, [
                $description,
                $min_price,
                $max_price,
                $proposal_id
            ]);
        }
    }

    public function addViewCount($proposal_id)
    {
        $sql = "UPDATE Proposals SET view_count = view_count + 1 WHERE Proposal_id = ?";
        return $this->executeNonQuery($sql, [$proposal_id]);
    }

    public function deleteProposal($id)
    {
        $sql = "DELETE FROM Proposals WHERE Proposal_id = ?";
        return $this->executeNonQuery($sql, [$id]);
    }

    public function getByFreelancer($freelancer_id): array
    {
        $sql = "SELECT p.*, c.category_name, s.subcategory_name,
                       (SELECT COUNT(*) FROM offers o WHERE o.proposal_id = p.proposal_id) as offer_count
                FROM proposals p
                INNER JOIN categories c ON p.category_id = c.category_id
                INNER JOIN subcategories s ON p.subcategory_id = s.subcategory_id
                WHERE p.freelancer_id = ?
                ORDER BY p.created_at DESC";

        return $this->executeQuery($sql, [$freelancer_id]);
    }
    public function getProposalsByCategory($categoryId)
    {
        $sql = "SELECT p.*, 
                   u.username, 
                   c.category_name, 
                   s.subcategory_name
            FROM proposals p
            JOIN fiverr_clone_users u ON p.freelancer_id = u.user_id
            JOIN categories c ON p.category_id = c.category_id
            LEFT JOIN subcategories s ON p.subcategory_id = s.subcategory_id
            WHERE p.category_id = ?
            ORDER BY p.created_at DESC";
        return $this->executeQuery($sql, [$categoryId]);
    }

    public function getProposalsBySubcategory($subcategoryId)
    {
        $sql = "SELECT p.*, 
                   u.username, 
                   c.category_name, 
                   s.subcategory_name
            FROM proposals p
            JOIN fiverr_clone_users u ON p.freelancer_id = u.user_id
            JOIN categories c ON p.category_id = c.category_id
            LEFT JOIN subcategories s ON p.subcategory_id = s.subcategory_id
            WHERE p.subcategory_id = ?
            ORDER BY p.created_at DESC";
        return $this->executeQuery($sql, [$subcategoryId]);
    }

}
?>