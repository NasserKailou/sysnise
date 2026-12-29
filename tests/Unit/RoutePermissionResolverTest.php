<?php

namespace Tests\Unit;

use App\Support\Access\RoutePermissionResolver;
use PHPUnit\Framework\TestCase;

class RoutePermissionResolverTest extends TestCase
{
    private function name(?string $route, string $uri = 'x', string $method = 'GET'): string
    {
        return (new RoutePermissionResolver())->suggest($route, $uri, $method)['name'];
    }

    public function test_crud_actions_are_collapsed(): void
    {
        $this->assertSame('zones.view', $this->name('zones.index'));
        $this->assertSame('zones.view', $this->name('zones.show'));
        $this->assertSame('zones.create', $this->name('zones.create'));
        $this->assertSame('zones.create', $this->name('zones.store', 'zones', 'POST'));
        $this->assertSame('zones.update', $this->name('zones.edit'));
        $this->assertSame('zones.update', $this->name('zones.update', 'zones/1', 'PUT'));
        $this->assertSame('zones.delete', $this->name('zones.destroy', 'zones/1', 'DELETE'));
    }

    public function test_nested_resources(): void
    {
        $this->assertSame('cadre_logiques.produits.view', $this->name('cadre_logiques.produits.index'));
        $this->assertSame('projets.prorogation.delete', $this->name('projets.prorogation.destroy'));
    }

    public function test_camel_case_actions_keep_their_subject(): void
    {
        $this->assertSame('projets.cadreProjet.create', $this->name('projets.storeCadreProjet', 'x', 'POST'));
        $this->assertSame('projets.cadreProjet.update', $this->name('projets.editCadreProjet'));
        $this->assertSame('projets.cadreProjet.update', $this->name('projets.updateCadreProjet', 'x', 'POST'));
        $this->assertSame('projets.cadreProjet.view', $this->name('projets.cadreProjet'));
        $this->assertSame('projets.associations.view', $this->name('projets.viewAssociations'));
    }

    public function test_form_and_submit_share_one_permission(): void
    {
        $this->assertSame('zones.upload.execute', $this->name('zones.showUploadForm'));
        $this->assertSame('zones.upload.execute', $this->name('zones.upload', 'x', 'POST'));
        $this->assertSame('donneeIndicateur.parametreSaisie.execute', $this->name('donneeIndicateur.parametreSaisie.form'));
        $this->assertSame('donneeIndicateur.parametreSaisie.execute', $this->name('donneeIndicateur.parametreSaisie', 'x', 'POST'));
    }

    public function test_unnamed_routes_use_the_uri(): void
    {
        $this->assertSame('afficher_cmr.view', $this->name(null, 'afficher_cmr/{cadre_id}'));
        $this->assertSame('export_data_template.view', $this->name(null, 'export_data_template'));
        $this->assertSame('import.execute', $this->name(null, 'import', 'POST'));
    }

    public function test_route_key(): void
    {
        $r = new RoutePermissionResolver();
        $this->assertSame('zones.index', $r->keyFor('zones.index', 'zones'));
        $this->assertSame('GET /afficher_cmr/{cadre_id}', $r->keyFor(null, 'afficher_cmr/{cadre_id}', 'get'));
    }
}
