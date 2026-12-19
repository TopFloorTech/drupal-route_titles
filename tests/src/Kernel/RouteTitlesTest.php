<?php

namespace Drupal\Tests\route_titles\Kernel;

use Drupal\KernelTests\KernelTestBase;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;
use Symfony\Component\Routing\Route;
use Symfony\Component\Routing\RouteCollection;

/**
 * Tests the route title override.
 *
 * @group route_titles
 */
#[RunTestsInSeparateProcesses]
class RouteTitlesTest extends KernelTestBase {

  protected static $modules = ['system', 'route_titles'];

  /**
   * Configured titles are applied to matching routes only.
   */
  public function testRouteSubscriberOverridesTitle() {
    $this->config('route_titles.settings')
      ->set('titles', "test.a|New title\n\ntest.missing|Ignored\n")
      ->save();
    $collection = new RouteCollection();
    $collection->add('test.a', new Route('/a', ['_title' => 'Old']));
    $collection->add('test.b', new Route('/b', ['_title' => 'Keep']));
    $this->container->get('route_titles.route_subscriber')->onAlterRoutes(new \Drupal\Core\Routing\RouteBuildEvent($collection));
    $this->assertSame('New title', $collection->get('test.a')->getDefault('_title'));
    $this->assertSame('Keep', $collection->get('test.b')->getDefault('_title'));
  }

  /**
   * The settings form builds and the module's preprocess runs.
   */
  public function testSettingsFormBuilds() {
    $form = \Drupal::formBuilder()->getForm('Drupal\route_titles\Form\SettingsForm');
    $this->assertArrayHasKey('titles', $form);
    $this->config('route_titles.settings')->set('titles', "other.route|X")->save();
    $vars = ['title' => 'orig'];
    route_titles_preprocess_page_title($vars);
    $this->assertSame('orig', $vars['title']);
  }

}
