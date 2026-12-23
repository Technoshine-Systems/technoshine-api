<?php
declare(strict_types=1);

final class PublicContentController
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function services(?string $slug = null): array
    {
        if ($slug === null) {
            $statement = $this->db->query(
                'SELECT slug, title, summary, hero_image_url
                 FROM service_pages
                 ORDER BY id ASC'
            );
            return $statement->fetchAll();
        }

        $statement = $this->db->prepare(
            'SELECT slug, title, summary, hero_image_url
             FROM service_pages
             WHERE slug = :slug
             LIMIT 1'
        );
        $statement->execute(['slug' => $slug]);
        $record = $statement->fetch();
        if ($record === false) {
            throw new ApiException('Service not found.', 404);
        }

        return $record;
    }

    public function serviceImages(?string $id = null): array
    {
        $sql = 'SELECT service_images.id, service_images.service_slug, service_images.image_url,
                       service_images.alt_text, service_images.caption, service_images.sort_order
                FROM service_images
                INNER JOIN service_pages ON service_pages.slug = service_images.service_slug';
        if ($id === null) {
            $statement = $this->db->query($sql . ' ORDER BY service_images.service_slug, service_images.sort_order');
            return $statement->fetchAll();
        }

        $statement = $this->db->prepare($sql . ' WHERE service_images.id = :id LIMIT 1');
        $statement->execute(['id' => $id]);
        $record = $statement->fetch();
        if ($record === false) {
            throw new ApiException('Service image not found.', 404);
        }

        return $record;
    }

    public function galleryImages(?string $id = null): array
    {
        $columns = 'id, title, location, image_url, alt_text, sort_order, is_featured, is_hero';
        if ($id === null) {
            $statement = $this->db->query(
                'SELECT ' . $columns . '
                 FROM gallery_images
                 WHERE is_published = 1
                 ORDER BY sort_order ASC, id ASC'
            );
            return $statement->fetchAll();
        }

        $statement = $this->db->prepare(
            'SELECT ' . $columns . '
             FROM gallery_images
             WHERE id = :id AND is_published = 1
             LIMIT 1'
        );
        $statement->execute(['id' => $id]);
        $record = $statement->fetch();
        if ($record === false) {
            throw new ApiException('Published gallery image not found.', 404);
        }

        return $record;
    }

    public function socialReels(): array
    {
        $statement = $this->db->query(
            'SELECT id, title, href, sort_order
             FROM social_reels
             WHERE is_published = 1
             ORDER BY sort_order ASC, id ASC'
        );

        return $statement->fetchAll();
    }

    public function employees(?string $employeeId = null): array
    {
        $columns = 'employee_id, name, position, department, org_group,
                    reports_to_employee_id, photo_url, status';
        if ($employeeId === null) {
            $statement = $this->db->query(
                'SELECT ' . $columns . '
                 FROM employees
                 WHERE status = \'active\' AND deleted_at IS NULL
                 ORDER BY department ASC, name ASC'
            );
            return $statement->fetchAll();
        }

        $statement = $this->db->prepare(
            'SELECT ' . $columns . '
             FROM employees
             WHERE employee_id = :employee_id AND status = \'active\' AND deleted_at IS NULL
             LIMIT 1'
        );
        $statement->execute(['employee_id' => $employeeId]);
        $record = $statement->fetch();
        if ($record === false) {
            throw new ApiException('Active employee not found.', 404);
        }

        return $record;
    }
}
