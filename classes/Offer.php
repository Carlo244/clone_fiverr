<?php

class Offer extends Database
{

    private function hasSubmittedOffer($client_id, $proposal_id)
    {
        $sql = "SELECT COUNT(*) as count 
            FROM offers 
            WHERE client_id = ? AND proposal_id = ?";
        $result = $this->executeQuerySingle($sql, [$client_id, $proposal_id]);
        return $result && $result['count'] > 0;
    }


    public function createOffer($client_id, $proposal_id, $offer_details, $offered_price)
    {
        // Check if client already submitted an offer for this proposal
        if ($this->hasSubmittedOffer($client_id, $proposal_id)) {
            return [
                "success" => false,
                "message" => "Error: You already submitted an offer for this proposal."
            ];
        }

        // Insert new offer
        $sql = "INSERT INTO offers (proposal_id, client_id, offer_details, offered_price) 
            VALUES (?, ?, ?, ?)";
        $this->executeNonQuery($sql, [$proposal_id, $client_id, $offer_details, $offered_price]);

        return [
            "success" => true,
            "message" => "Offer submitted successfully!"
        ];
    }


    public function getOfferById($offer_id, $client_id)
    {
        $sql = "SELECT 
                o.offer_id,
                o.offer_details,
                o.offered_price,
                o.created_at AS offer_date,
                p.title AS proposal_title,
                u.username AS freelancer_name
            FROM offers o
            INNER JOIN proposals p ON o.proposal_id = p.proposal_id
            INNER JOIN fiverr_clone_users u ON p.freelancer_id = u.user_id
            WHERE o.offer_id = ? AND o.client_id = ?
            LIMIT 1";
        return $this->executeQuerySingle($sql, [$offer_id, $client_id]);
    }

    public function updateOffer($offer_id, $client_id, $offer_details, $offered_price)
    {
        try {
            $sql = "UPDATE offers SET offer_details = ?, offered_price = ?
                WHERE offer_id = ? AND client_id = ?";
            $this->executeNonQuery($sql, [$offer_details, $offered_price, $offer_id, $client_id]);
            return ["success" => true, "message" => "Offer updated successfully!"];
        } catch (PDOException $e) {
            return ["success" => false, "message" => "Error updating offer: " . $e->getMessage()];
        }
    }

    public function deleteOffer($offer_id, $client_id)
    {
        try {
            $sql = "DELETE FROM offers WHERE offer_id = ? AND client_id = ?";
            $this->executeNonQuery($sql, [$offer_id, $client_id]);
            return ["success" => true, "message" => "Offer deleted successfully!"];
        } catch (PDOException $e) {
            return ["success" => false, "message" => "Error deleting offer: " . $e->getMessage()];
        }
    }

    public function getOffersByClient($client_id)
    {
        $sql = "SELECT 
                    o.offer_id,
                    o.offer_details,
                    o.offered_price,
                    o.created_at AS offer_date,
                    p.title AS proposal_title,
                    u.username AS freelancer_name
                FROM offers o
                INNER JOIN proposals p ON o.proposal_id = p.proposal_id
                INNER JOIN fiverr_clone_users u ON p.freelancer_id = u.user_id
                WHERE o.client_id = ?
                ORDER BY o.created_at DESC";

        return $this->executeQuery($sql, [$client_id]);
    }

    public function getOffersReceivedByFreelancer($freelancer_id)
    {
        $sql = "SELECT o.offer_id, o.proposal_id, o.offer_details, o.offered_price, o.created_at AS offer_date,
                   p.title AS proposal_title,
                   c.username AS client_name
            FROM offers o
            JOIN proposals p ON o.proposal_id = p.proposal_id
            JOIN fiverr_clone_users c ON o.client_id = c.user_id
            WHERE p.freelancer_id = ?
            ORDER BY o.created_at DESC";

        return $this->executeQuery($sql, [$freelancer_id]);
    }
    public function getOfferForFreelancer($offer_id, $freelancer_id)
    {
        $sql = "SELECT o.offer_id, o.proposal_id, o.offer_details, o.offered_price, o.created_at AS offer_date,
                   p.title AS proposal_title,
                   c.username AS client_name
            FROM offers o
            JOIN proposals p ON o.proposal_id = p.proposal_id
            JOIN fiverr_clone_users c ON o.client_id = c.user_id
            WHERE o.offer_id = ? AND p.freelancer_id = ?";

        return $this->executeQuerySingle($sql, [$offer_id, $freelancer_id]);
    }

}
?>